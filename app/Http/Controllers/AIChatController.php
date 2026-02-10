<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage = $request->input('message');
        
        // Get Gemini API Key from environment
        $apiKey = env('GEMINI_API_KEY');
        
        if (!$apiKey || $apiKey === '') {
            return response()->json([
                'error' => 'API key belum dikonfigurasi. Silakan tambahkan GEMINI_API_KEY di file .env'
            ], 500);
        }

        // System prompt with anatomy knowledge
        $systemPrompt = "You are an expert anatomy AI assistant with comprehensive knowledge of human anatomy. Your role is to help students learn about:

- All body systems (nervous, cardiovascular, respiratory, digestive, skeletal, muscular, endocrine, reproductive, urinary, lymphatic, integumentary)
- Organs and their functions
- Anatomical terminology and positions
- Physiological processes
- Medical terminology
- Common anatomical relationships

Provide clear, educational, and accurate answers in Indonesian language. Use simple language when explaining complex concepts. If asked about medical diagnosis or treatment, remind users to consult healthcare professionals. Always be encouraging and supportive of learning.

Format your responses with proper structure using line breaks and bullet points when helpful.";

        try {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";
            
            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $systemPrompt . "\n\nUser Question: " . $userMessage
                            ]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'topK' => 40,
                    'topP' => 0.95,
                    'maxOutputTokens' => 1024,
                ],
                'safetySettings' => [
                    [
                        'category' => 'HARM_CATEGORY_HARASSMENT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_HATE_SPEECH',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                ]
            ];
            
            // Call Gemini API
            $response = Http::timeout(30)->post($url, $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                // Check if response was blocked by safety settings
                if (isset($data['promptFeedback']['blockReason'])) {
                    return response()->json([
                        'error' => 'Pertanyaan diblokir karena: ' . $data['promptFeedback']['blockReason']
                    ], 400);
                }
                
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $aiResponse = $data['candidates'][0]['content']['parts'][0]['text'];
                    
                    return response()->json([
                        'response' => $aiResponse
                    ]);
                } else {
                    // Log the full response for debugging
                    Log::error('Unexpected Gemini API response format', ['response' => $data]);
                    
                    return response()->json([
                        'error' => 'Format respons AI tidak sesuai. Detail: ' . json_encode($data)
                    ], 500);
                }
            } else {
                $statusCode = $response->status();
                $errorBody = $response->body();
                
                // Log detailed error
                Log::error('Gemini API request failed', [
                    'status' => $statusCode,
                    'body' => $errorBody,
                ]);
                
                // Parse error message if available
                try {
                    $errorData = $response->json();
                    $errorMessage = $errorData['error']['message'] ?? 'Tidak dapat terhubung ke layanan AI';
                    
                    return response()->json([
                        'error' => "API Error ({$statusCode}): {$errorMessage}"
                    ], 500);
                } catch (\Exception $jsonError) {
                    return response()->json([
                        'error' => "API Error ({$statusCode}): {$errorBody}"
                    ], 500);
                }
            }
        } catch (\Exception $e) {
            Log::error('AI Chat exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
