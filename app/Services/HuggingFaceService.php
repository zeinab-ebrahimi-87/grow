<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HuggingFaceService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.huggingface.key');
    }

    public function generateResponse($prompt)
    {
        // استفاده از مدل رایگان و سریع Mistral
        $model = 'mistralai/Mistral-7B-Instruct-v0.2';
        $url = "https://api-inference.huggingface.co/models/{$model}";

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($url, [
            'inputs' => "شما دستیار هوشمند اپلیکیشن GROW هستید. به زبان فارسی و کوتاه پاسخ دهید. سوال: " . $prompt,
            'parameters' => [
                'max_new_tokens' => 500,
                'temperature' => 0.7,
            ]
        ]);

        if ($response->successful()) {
            $result = $response->json();
            // استخراج متن از پاسخ Hugging Face
            return $result[0]['generated_text'] ?? 'متاسفانه پاسخی دریافت نشد.';
        }

        return 'خطا در ارتباط با هوش مصنوعی: ' . $response->body();
    }
}