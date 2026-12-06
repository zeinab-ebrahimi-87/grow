<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class PollinationsService
{
    public function generateResponse(string $prompt): string
    {
        try {
            $url = rtrim(config('services.pollinations.url', 'https://text.pollinations.ai'), '/') . '/' . urlencode($prompt);
            $response = Http::timeout((int) config('services.pollinations.timeout', 30))->get($url);

            if ($response->successful()) {
                return $response->body();
            }

            report(new \RuntimeException('Pollinations returned HTTP ' . $response->status()));
            return 'در حال حاضر امکان دریافت پاسخ از دستیار هوشمند وجود ندارد.';
        } catch (Throwable $exception) {
            report($exception);
            return 'ارتباط با دستیار هوشمند برقرار نشد. لطفاً بعداً دوباره تلاش کنید.';
        }
    }
}
