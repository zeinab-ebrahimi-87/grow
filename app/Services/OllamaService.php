<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class OllamaService
{
    public function generateResponse(array $messages): string
    {
        try {
            $response = Http::timeout((int) config('services.ollama.timeout', 120))
                ->post(rtrim(config('services.ollama.url', 'http://127.0.0.1:11434'), '/') . '/api/chat', [
                    'model' => config('services.ollama.model', 'llama3'),
                    'messages' => $messages,
                    'stream' => false,
                ]);

            if ($response->successful()) {
                return $response->json('message.content') ?: 'پاسخی دریافت نشد.';
            }

            report(new \RuntimeException('Ollama returned HTTP ' . $response->status()));
            return 'در حال حاضر امکان دریافت پاسخ از دستیار هوشمند وجود ندارد.';
        } catch (Throwable $exception) {
            report($exception);
            return 'ارتباط با دستیار هوشمند برقرار نشد. لطفاً بعداً دوباره تلاش کنید.';
        }
    }
}
