<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function respond(Request $request)
    {
        $question = trim($request->input('message', ''));

        if ($question === '') {
            return response()->json(['reply' => 'Please ask a question before sending.'], 400);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.openai.key'),
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a helpful school assistant.'],
                    ['role' => 'user', 'content' => $question],
                ],
            ]);

            if ($response->failed()) {
                $errorMessage = $response->json('error.message') ?? 'OpenAI request failed.';
                return response()->json(['reply' => 'Chatbot service error: ' . $errorMessage], 500);
            }

            $reply = $response->json('choices.0.message.content') ?? 'Sorry, I could not generate a reply.';
            return response()->json(['reply' => $reply]);
        } catch (\Exception $e) {
            \Log::error('ChatbotController respond error', ['message' => $e->getMessage()]);
            return response()->json(['reply' => 'Sorry, the chatbot service is currently unavailable.'], 500);
        }
    }
}
 