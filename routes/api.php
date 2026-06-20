<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TryOnController;
use App\Http\Controllers\ChatbotController;

Route::post('/chatbot/message', [ChatbotController::class, 'sendMessage']);
Route::get('/chatbot/stats', [ChatbotController::class, 'getStats']);
Route::get('/chatbot/health', [ChatbotController::class, 'healthCheck']);
Route::post('/tryon/generate', [TryOnController::class, 'generate']);
