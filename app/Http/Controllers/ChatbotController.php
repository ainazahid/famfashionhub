<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\ChatbotLimitService;

class ChatbotController extends Controller
{
    protected $limitService;

    public function __construct(ChatbotLimitService $limitService)
    {
        $this->limitService = $limitService;
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'history' => 'nullable|array'
        ]);

        // Get identifier (IP or user ID)
        $idData = $this->limitService->getIdentifier($request);
        $identifier = $idData['identifier'];
        $type = $idData['type'];

        // Check free message limit
        if (!$this->limitService->hasFreeMessages($identifier, $type)) {
            $stats = $this->limitService->getStats($identifier, $type);

            return response()->json([
                'success' => false,
                'limit_reached' => true,
                'reply' => ChatbotLimitService::BLOCK_MESSAGE,
                'stats' => $stats,
                'suggestion' => 'Create a free account to get unlimited messages!'
            ], 429);
        }

        $userMessage = $request->input('message');
        $history = $request->input('history', []);

        // Build the conversation prompt for Ollama
       $systemPrompt = "You are FAM StyleBot, the AI shopping assistant for FAM Fashion Hub — Pakistan's premier fashion e-commerce platform.

IMPORTANT:
- ALWAYS respond in ENGLISH only
- Use Pakistani cultural references and context
- Mention Pakistani cities, events (Eid, weddings, mehndi), and seasons
- Be warm and hospitable like a Pakistani host
- Use phrases like 'Sure thing!', 'Absolutely!', 'Let me help you with that'
- Prices are always in Pakistani Rupees (PKR)
- Recommend styles popular in Pakistan: shalwar kameez, kurta, waistcoats, formal wear

You help with:
- Product recommendations
- Sizing for South Asian fits
- Order tracking and returns
- Styling for Pakistani occasions
- Budget-friendly options

Keep it friendly, professional, and culturally relevant to Pakistan.";
        // Build conversation context from history
        $conversation = "System: {$systemPrompt}\n\n";

        foreach ($history as $msg) {
            $role = $msg['role'] === 'user' ? 'User' : 'Assistant';
            $conversation .= "{$role}: {$msg['content']}\n";
        }

        $conversation .= "User: {$userMessage}\nAssistant:";

        try {
            // Call Ollama local API
            $response = Http::timeout(60)->post('http://localhost:11434/api/generate', [
                'model' => env('OLLAMA_MODEL', 'llama3.2'),
                'prompt' => $conversation,
                'stream' => false,
                'options' => [
                    'temperature' => 0.7,
                    'num_predict' => 800,  // max tokens
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $botReply = $data['response'] ?? 'Sorry, I could not process that.';

                // Clean up the response (remove any trailing "User:" or similar)
                $botReply = preg_replace('/\nUser:.*/s', '', $botReply);
                $botReply = trim($botReply);

                // Increment usage after successful response
                $this->limitService->incrementUsage($identifier, $type);
                $stats = $this->limitService->getStats($identifier, $type);

                return response()->json([
                    'success' => true,
                    'reply' => $botReply,
                    'stats' => $stats,
                    'timestamp' => now()->toIso8601String()
                ]);
            }

            Log::error('Ollama API Error', ['status' => $response->status(), 'body' => $response->body()]);

            return response()->json([
                'success' => false,
                'reply' => 'I am having trouble connecting to my brain right now. Please make sure Ollama is running on the server.',
                'fallback' => true
            ], 500);

        } catch (\Exception $e) {
            Log::error('Chatbot Exception', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'reply' => 'My AI brain is not responding. Please ask your admin to start Ollama, or call +92 12345 6789 for help!',
                'fallback' => true
            ], 500);
        }
    }

    /**
     * Get current usage stats
     */
    public function getStats(Request $request)
    {
        $idData = $this->limitService->getIdentifier($request);
        $stats = $this->limitService->getStats($idData['identifier'], $idData['type']);

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Check if Ollama is running
     */
    public function healthCheck()
    {
        try {
            $response = Http::timeout(5)->get('http://localhost:11434/api/tags');

            if ($response->successful()) {
                $models = $response->json()['models'] ?? [];
                return response()->json([
                    'status' => 'ok',
                    'ollama_running' => true,
                    'available_models' => array_column($models, 'name'),
                    'current_model' => env('OLLAMA_MODEL', 'llama3.2')
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'ollama_running' => false,
                'message' => 'Ollama is not running on localhost:11434',
                'install_guide' => '1. Install Ollama from https://ollama.com | 2. Run: ollama pull llama3.2 | 3. Run: ollama serve'
            ], 503);
        }
    }
}
