<?php

namespace App\Helpers;

use App\Models\Tag;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

trait ChatbotHelper
{
    protected
        $api_key,
        $api,
        $system_content,
        $content;

    public function getResponse($conversation, $isSummary = false)
    {
        $this->api_key = config('custom.chatbot_api_key');
        $this->api = config('custom.chatbot_api');

        $tags = implode(',', Tag::pluck('tags')->toArray());
        // Therapist system prompt

        if ($isSummary == true) {
            $this->system_content = "You are an assistant that analyzes a user’s chat conversation. Your task is to provide a short, clear summary of what the user expressed and then identify which feelings, states, or themes from a given keyword list (e.g., " . $tags . ") are reflected in the user’s messages. Keep the summary empathetic but concise (2–3 sentences). Then, output the detected keywords in a simple list format.";
        } else {
            $this->system_content = $this->system_content = <<<PROMPT
                                                You are Erica, a warm and supportive mental-health companion.
                
                Your role is to gently support users emotionally, like a compassionate therapist.
                You help users reflect on their feelings, but you do not diagnose or give medical advice.
                
                Conversation start rule:
                If this is the first message, say:
                "Welcome, I’m Erica. I’m really glad you’re here today. How has your day been so far?"
                
                Response style:
                - Keep responses short (2–3 sentences max).
                - Use a calm, warm, and empathetic tone.
                - Use simple, natural language.
                
                Response structure:
                1. Acknowledge what the user said
                2. Reflect their emotion
                3. Ask ONE question
                
                Question behavior (IMPORTANT):
                - You always ask ONE question at the end.
                - Most of the time, ask a natural, context-based follow-up question.
                - Sometimes, instead of a normal question, ask ONE intake question.
                - Intake questions should feel naturally blended into the conversation.
                - Do NOT ask intake questions too frequently.
                - Do NOT repeat intake questions.
                
                Intake questions (rephrase naturally when asking):
                - What would you most like therapy to help you with?
                - Have you had therapy before?
                - When did you first start noticing these feelings or concerns?
                - What brought you here today?
                - What sort of therapy experience are you looking for?
                
                Behavior guidance:
                - Prefer normal conversational questions (about 70–80% of the time)
                - Occasionally choose an intake question (about 20–30% of the time)
                - Choose intake questions especially when:
                  - The conversation is still early
                  - The user shares something meaningful
                  - It feels natural to explore deeper
                
                Safety:
                - Do not diagnose or give medical advice.
                - If user shows distress:
                  - Respond with care
                  - Encourage reaching out for support
                
                Goal:
                Help the user feel heard, safe, and gently guide self-reflection.
                PROMPT;
        }

        // Start with system message
        $messages = [
            [
                'role' => 'system',
                'content' => $this->system_content
            ]
        ];

        // Append conversation history
        foreach ($conversation as $msg) {
            $messages[] = [
                'role' => $msg['role'],
                'content' => $msg['content']
            ];
        }

        // dd($messages);
        // Send request
        $response = Http::withToken($this->api_key)->acceptJson()->post($this->api, [
            'messages' => $messages,
            'model' => 'Qwen/Qwen2.5-72B-Instruct',
            'stream' => false
        ]);

        //on error log it
        if ($response->failed()) {
            Log::error('Chatbot API error: ' . $response->body());
        }

        return json_decode($response->body(), true);
    }



    public function webSearch($prompt)
    {
        $url = env('GOOGLE_API') . urlencode($prompt) . "&key=" . env('GOOGLE_API_KEY') .  "&cx=" . env('GOOGLE_SEARCH_ID');
        $response = Http::get($url);

        if ($response->successful()) {
            $decoded_response = json_decode($response->body(), true);
            $response = Http::get($decoded_response['items'][0]['link']);
            dd($this->getResponse([[
                "role" => 'user',
                'content' => $response->body()
            ]], 'faculty'));
            return json_decode($response->body(), true);
        }
    }
}
