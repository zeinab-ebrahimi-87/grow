<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\PollinationsService;
use Illuminate\Support\Facades\RateLimiter;

class AiChat extends Component
{
    public $messages = [];
    public $newMessage = '';
    public $isLoading = false;

    public function mount()
    {
        $this->messages[] = [
            'role' => 'ai',
            'content' => 'سلام ' . auth()->user()->name . '! من دستیار هوشمند GROW هستم. چطور می‌توانم امروز به شما کمک کنم؟'
        ];
    }

    public function sendMessage()
    {
        $validated = $this->validate([
            'newMessage' => 'required|string|max:5000',
        ]);

        $rateLimitKey = 'grow-ai-chat:' . auth()->id();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 10)) {
            $this->addError('newMessage', 'تعداد درخواست‌ها بیش از حد مجاز است. کمی بعد دوباره تلاش کنید.');
            return;
        }
        RateLimiter::hit($rateLimitKey, 60);

        $this->messages[] = [
            'role' => 'user',
            'content' => $validated['newMessage']
        ];

        $userText = $validated['newMessage'];
        $this->newMessage = '';
        $this->isLoading = true;

        // استفاده از سرویس Pollinations
        $pollinations = new PollinationsService();
        
        // یک پرامپت (دستور) به AI می‌دیم تا فارسی و مفید جواب بده
        $prompt = "شما دستیار هوشمند اپلیکیشن GROW هستید. به زبان فارسی، کوتاه و مفید پاسخ دهید. سوال کاربر: " . $userText;
        
        $response = $pollinations->generateResponse($prompt);

        $this->messages[] = [
            'role' => 'ai',
            'content' => $response
        ];
        
        $this->isLoading = false;
    }

    public function render()
    {
        return view('livewire.ai-chat');
    }
}