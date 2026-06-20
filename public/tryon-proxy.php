<?php
// Direct proxy for Virtual Try-On - bypasses Laravel routing issues
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$GEMINI_API_KEY = 'AIzaSyBqd1xqTQ6GY1EhLxYa9DnpPSBP4btwZJc';
// CORRECT model name for image generation (from official Google AI docs)
$GEMINI_API_URL = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-image:generateContent';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'POST only']);
    exit;
}

try {
    // Check files
    if (empty($_FILES['person_image']) || empty($_FILES['product_image'])) {
        throw new Exception('Both images required');
    }

    $personFile = $_FILES['person_image'];
    $productFile = $_FILES['product_image'];
    $description = $_POST['product_description'] ?? 'clothing item';

    // Validate
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($personFile['type'], $allowed) || !in_array($productFile['type'], $allowed)) {
        throw new Exception('Invalid image type. Use JPG, PNG, or WebP');
    }

    // Convert to base64
    $personBase64 = base64_encode(file_get_contents($personFile['tmp_name']));
    $productBase64 = base64_encode(file_get_contents($productFile['tmp_name']));
    $personMime = $personFile['type'];
    $productMime = $productFile['type'];

    // Build prompt
    $prompt = "Create a photorealistic virtual try-on image. Take the person from the first image and dress them in the {$description} from the second image. Keep the person's face, hair, body shape, skin tone, and pose exactly the same. The clothing should fit naturally with realistic draping, wrinkles, and folds. Match the original lighting and background. Only change the clothing, nothing else.";

    // Build payload
    $payload = [
        'contents' => [
            [
                'parts' => [
                    ['inlineData' => ['mimeType' => $personMime, 'data' => $personBase64]],
                    ['inlineData' => ['mimeType' => $productMime, 'data' => $productBase64]],
                    ['text' => $prompt]
                ]
            ]
        ],
        'generationConfig' => [
            'responseModalities' => ['TEXT', 'IMAGE'],
            'temperature' => 0.3
        ]
    ];

    // Call Gemini API
    $ch = curl_init($GEMINI_API_URL . '?key=' . $GEMINI_API_KEY);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        throw new Exception('Gemini API error (HTTP ' . $httpCode . '): ' . substr($response, 0, 500));
    }

    $data = json_decode($response, true);

    // Extract image
    $generatedImage = null;
    $textResponse = '';

    if (isset($data['candidates'][0]['content']['parts'])) {
        foreach ($data['candidates'][0]['content']['parts'] as $part) {
            if (isset($part['inlineData']['data'])) {
                $generatedImage = $part['inlineData']['data'];
            }
            if (isset($part['text'])) {
                $textResponse .= $part['text'] . ' ';
            }
        }
    }

    if (!$generatedImage) {
        throw new Exception('No image generated. Response: ' . trim($textResponse));
    }

    echo json_encode([
        'success' => true,
        'image' => 'data:image/png;base64,' . $generatedImage,
        'description' => $description
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}