<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIService
{
    protected string $apiUrl = 'https://api.openai.com/v1/chat/completions';
    protected string $defaultModel = 'gpt-5-mini';

    public function chat(array $messages, ?string $model = null): string
    {
        return $messages[1]['content'];
        $model = $model ?? $this->defaultModel;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.openai.api_key'),
            'Content-Type'  => 'application/json',
        ])->post($this->apiUrl, [
            'model' => $model,
            'messages' => $messages,
        ]);

        if ($response->failed()) {
            Log::error('OpenAI API error', ['response' => $response->body()]);
            throw new \Exception('OpenAI API request failed: ' . $response->body());
        }

        return trim($response->json('choices.0.message.content') ?? '');
    }

    public function translate(string $text, string $targetLanguage = 'English'): string
    {
        return $text;
        return $this->chat([
            ['role' => 'system', 'content' => "You are a translation assistant. Translate everything into {$targetLanguage}. The word course is usually 'lëndë'."],
            ['role' => 'user', 'content' => $text],
        ]);
    }

    public function summarize(string $text): string
    {
        return $this->chat([
            ['role' => 'system', 'content' => 'You are a summarization assistant. Summarize the following text clearly and concisely.'],
            ['role' => 'user', 'content' => $text],
        ]);
    }

    public function rewrite(string $text, string $tone = 'formal'): string
    {
        return $this->chat([
            ['role' => 'system', 'content' => "Rewrite the text in a {$tone} tone, preserving the original meaning."],
            ['role' => 'user', 'content' => $text],
        ]);
    }

    public function evaluateSyllabus(string $text, string $type, string $course): string
    {
        return $this->chat([
            ['role' => 'system', 'content' => "You are a syllabus evaluation assistant. Evaluate the following using a scale of 1 to 10. 1 being the worst and 10 being the best. Return only the number."],
            ['role' => 'user', 'content' => "Type: {$type}"],
            ['role' => 'user', 'content' => "Course Name: {$course}"],
            ['role' => 'user', 'content' => "Text: {$text}"],
        ]);
    }

    public function improveSyllabus(string $text, string $type, string $course): string
    {
        return $this->chat([
            ['role' => 'system', 'content' => "You are a syllabus improvement assistant. Improve the following text. Return only the improved text."],
            ['role' => 'user', 'content' => "Type: {$type}"],
            ['role' => 'user', 'content' => "Course Name: {$course}"],
            ['role' => 'user', 'content' => "Text: {$text}"],
        ]);
    }
    
}