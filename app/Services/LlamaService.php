<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class LlamaService
{
    public function generateResponse(array $messages)
    {
        $lastMessage = '';
        foreach (array_reverse($messages) as $msg) {
            if ($msg['role'] === 'user') {
                $lastMessage = mb_strtolower($msg['content']);
                break;
            }
        }

        if (
            str_contains($lastMessage, 'تو کی هستی') || 
            str_contains($lastMessage, 'چیکار میکنی') || 
            str_contains($lastMessage, 'کارت چیه') || 
            str_contains($lastMessage, 'کاربردت چیه') || 
            str_contains($lastMessage, 'grow چیه') ||
            str_contains($lastMessage, 'این برنامه چیه') ||
            str_contains($lastMessage, 'این اپلیکیشن چیه') ||
            str_contains($lastMessage, 'این وب اپلیکیشن چیه') ||
            str_contains($lastMessage, 'درباره خودت بگو') ||
            str_contains($lastMessage, 'خودت رو معرفی کن')
        ) {
            return "من **دستیار هوشمند GROW** هستم! 🌱\n\nوظیفه من کمک به شما برای مدیریت بهتر زندگی شخصی و حرفه‌ایه. من اینجا هستم تا:\n\n۱. **اهداف شما رو تحلیل کنم:** بهتون کمک می‌کنم اهدافتون رو دقیق‌تر تعیین کنید و مسیر رسیدن بهشون رو پیدا کنید.\n۲. **برنامه‌ریزی هوشمند:** با توجه به کارهای روزانه، هفتگی و ماهانه‌تون، بهترین برنامه رو پیشنهاد می‌دم.\n۳. **حفظ انگیزه:** با تحلیل عادت‌هاتون و استمرارتون (Streak)، شما رو تشویق می‌کنم که ادامه بدید.\n\nمن مغز متفکر پلتفرم GROW هستم که با استفاده از مدل‌های زبانی پیشرفته (LLM) به شما در مسیر رشد فردی کمک می‌کنم. حالا بگید چطور می‌تونم امروز بهتون کمک کنم؟";
        }

        try {
            // سرویس متن رایگان و بدون نیاز به API Key
            $url = "https://text.pollinations.ai/" . urlencode($lastMessage);
            
            $systemPrompt = "شما دستیار هوشمند GROW هستید. به فارسی روان، صمیمی و کوتاه پاسخ دهید. ";
            
            $response = Http::withoutVerifying()
                ->timeout(30)
                ->withHeaders([
                    'Accept' => 'text/plain',
                ])->get($url . "?system=" . urlencode($systemPrompt));

            if ($response->successful()) {
                return trim($response->body());
            }

            return 'متاسفانه در حال حاضر پاسخی دریافت نشد. لطفاً دوباره تلاش کنید.';
            
        } catch (Exception $e) {
            return 'خطای شبکه: ' . $e->getMessage();
        }
    }
}