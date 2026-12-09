<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class OpenAiService
{
    protected $apiKey;
    protected $baseUrl = 'https://api.openai.com/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = env('OPENAI_API_KEY');
    }

    public function generateResponse(array $messages)
    {
        try {
            $response = Http::withoutVerifying()
                ->timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->post($this->baseUrl, [
                    'model' => 'gpt-4o-mini', 
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens' => 1000,
                ]);

            if ($response->successful()) {
                return $response->json()['choices'][0]['message']['content'];
            }

            // برای دیباگ اگر خطایی رخ داد (مثل کمبود شارژ)
            return 'خطا در دریافت پاسخ: ' . $response->status() . ' - ' . $response->body();
            
        } catch (Exception $e) {
            return 'خطای شبکه: ' . $e->getMessage();
        }
    }
}