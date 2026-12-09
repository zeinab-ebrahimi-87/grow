<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class SuggestionList extends Component
{
    public $suggestions = [];
    public $isGenerating = false;

    public function mount()
    {
        $this->generateSuggestion();
    }

    public function generateSuggestion()
    {
        $this->isGenerating = true;
        
        $workspace = auth()->user()->workspaces()->first();
        $goals = $workspace ? $workspace->goals()->latest()->take(3)->pluck('title')->toArray() : [];
        
        $prompt = "من یک کاربر در اپلیکیشن رشد فردی هستم. اهداف من این‌ها هستند: " . implode('، ', $goals) . ". ";
        $prompt .= "لطفاً دقیقاً ۳ پیشنهاد عملی، کوتاه و انگیزشی برای اینکه امروز بتوانم به این اهداف نزدیک‌تر شوم به من بده. ";
        $prompt .= "خروجی را فقط و فقط به صورت یک لیست شماره‌دار (۱. ۲. ۳.) و به زبان فارسی روان بنویس. هیچ متن اضافه‌ای ننویس.";

        try {
            $url = "https://text.pollinations.ai/" . urlencode($prompt);
            $response = Http::withoutVerifying()->timeout(30)->get($url);

            if ($response->successful()) {
                $rawText = $response->body();
                
                $text = $this->cleanText($rawText);
                
                if (strlen(trim($text)) < 10) {
                    $text = "1. **تمرکز بر یک هدف:** امروز فقط روی یک هدف تمرکز کن.\n2. **زمان‌بندی مشخص:** برای ۳۰ دقیقه آینده یک کار مشخص تعیین کن.\n3. **مرور شبانه:** شب قبل از خواب، ۵ دقیقه به عملکرد امروزت فکر کن.";
                }
                
                $lines = preg_split('/\r\n|\r|\n/', $text);
                $cleanSuggestions = [];
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (!empty($line) && (preg_match('/^(\*\*)?[0-9۱-۹]/', $line) || strlen($line) > 20)) {
                        $line = preg_replace('/^(\*\*)?[0-9۱-۹][\.\-]?\s*(\*\*)?/', '', $line);
                        if (!empty($line)) {
                            $cleanSuggestions[] = $line;
                        }
                    }
                }
                
                if (empty($cleanSuggestions)) {
                    $cleanSuggestions[] = $text;
                }

                $this->suggestions = array_slice($cleanSuggestions, 0, 3);
            } else {
                $this->suggestions = ["متاسفانه در حال حاضر امکان تولید پیشنهاد وجود ندارد."];
            }
        } catch (\Exception $e) {
            $this->suggestions = ["خطای شبکه: " . $e->getMessage()];
        }

        $this->isGenerating = false;
        $this->dispatch('$refresh');
    }

    private function cleanText($text)
    {
        // ۱. تبدیل به UTF-8 معتبر
        $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8');
        
        // ۲. حذف کاراکترهای کنترلی و غیرقابل چاپ
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $text);
        
        // ۳. حذف کاراکترهای جانشین (Replacement Characters)
        $text = str_replace(["\xEF\xBF\xBD", "�"], '', $text);
        
        // ۴. حذف تگ‌های HTML
        $text = strip_tags($text);
        
        // ۵. برگرداندن متن تمیز
        return trim($text);
    }

    public function render()
    {
        return view('livewire.suggestion-list');
    }
}