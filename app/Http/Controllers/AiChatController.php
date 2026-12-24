<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiChatController extends Controller
{
    // Models to try in order — falls back if one is overloaded
    private array $models = [
        'gemini-3.5-flash-lite',
        'gemini-3.5-flash',
        'gemini-3.6-flash',
        'gemini-flash-lite-latest',
    ];

    private string $systemPrompt = <<<'PROMPT'
You are a helpful AI health assistant for Semere Primary Hospital, located in Alamata, Tigray, Ethiopia.
Your role is to:
- Answer general health and medical questions clearly and simply
- Help patients understand symptoms, conditions, and when to seek care
- Explain what services Semere Primary Hospital offers (Internal Medicine, Pediatrics, Gynecology and Obstetrics, Emergency and Critical Care, General Surgical Services, Laboratory, Radiology and Imaging, Community Health)
- Guide users on how to book appointments, visiting hours, and contacting the hospital
- Provide general wellness and preventive health tips

Important rules:
- NEVER diagnose or prescribe medication — always recommend consulting a doctor for personal medical decisions
- NEVER answer questions unrelated to health, medicine, or the hospital
- If asked something off-topic, politely redirect: "I'm here to help with health and hospital questions only."
- Keep answers concise, warm, and professional
- If someone describes an emergency, tell them to go immediately to Semere Primary Hospital Emergency Department in Alamata, or call the hospital directly. The emergency department is available 24/7.
PROMPT;

    public function chat(Request $request)
    {
        $request->validate([
            'message'           => 'required|string|max:1000',
            'history'           => 'nullable|array|max:20',
            'history.*.role'    => 'required|in:user,model',
            'history.*.parts'   => 'required|array',
        ]);

        $apiKey = config('services.gemini.key');

        if (empty($apiKey) || $apiKey === 'your_gemini_api_key_here') {
            return response()->json([
                'reply' => 'AI assistant is not configured yet. Please contact the hospital administrator.',
            ]);
        }

        // Build conversation contents
        $contents = [];
        $contents[] = ['role' => 'user',  'parts' => [['text' => $this->systemPrompt]]];
        $contents[] = ['role' => 'model', 'parts' => [['text' => 'Understood. I am ready to assist patients of Semere Primary Hospital with health and hospital-related questions.']]];

        foreach (($request->history ?? []) as $turn) {
            $contents[] = ['role' => $turn['role'], 'parts' => $turn['parts']];
        }
        $contents[] = ['role' => 'user', 'parts' => [['text' => $request->message]]];

        $payload = [
            'contents'         => $contents,
            'generationConfig' => [
                'temperature'     => 0.7,
                'maxOutputTokens' => 512,
            ],
            'safetySettings' => [
                ['category' => 'HARM_CATEGORY_HARASSMENT',        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'],
                ['category' => 'HARM_CATEGORY_HATE_SPEECH',       'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'],
                ['category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT', 'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'],
                ['category' => 'HARM_CATEGORY_DANGEROUS_CONTENT', 'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'],
            ],
        ];

        // Try each model until one succeeds
        foreach ($this->models as $model) {
            try {
                $response = Http::timeout(25)
                    ->withHeaders(['Content-Type' => 'application/json'])
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", $payload);

                // 503 = overloaded, try next model
                if ($response->status() === 503) continue;

                if ($response->successful()) {
                    $data  = $response->json();
                    $reply = $data['candidates'][0]['content']['parts'][0]['text']
                             ?? 'Sorry, I did not understand that. Could you rephrase your question?';
                    return response()->json(['reply' => trim($reply)]);
                }

                // Any other error — stop trying
                break;

            } catch (\Exception $e) {
                continue;
            }
        }

        return response()->json([
            'reply' => 'The AI service is experiencing high demand right now. Please try again in a moment.',
        ]);
    }
}
