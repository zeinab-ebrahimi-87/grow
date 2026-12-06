<?php

namespace App\Livewire;

use App\Models\Conversation;
use App\Services\OllamaService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class AiAssistant extends Component
{
    public $conversations;
    public $activeConversationId;
    public $messages = [];
    public $newMessage = '';
    public $isLoading = false;

    private function conversationsQuery()
    {
        return Conversation::where('user_id', auth()->id());
    }

    public function mount()
    {
        $this->conversations = $this->conversationsQuery()->latest()->get();

        if ($this->conversations->isEmpty()) {
            $this->createNewConversation();
        } else {
            $this->selectConversation($this->conversations->first()->id);
        }
    }

    public function createNewConversation()
    {
        $conv = auth()->user()->conversations()->create([
            'title' => 'گفتگوی جدید ' . now()->format('H:i'),
        ]);

        $this->conversations = $this->conversationsQuery()
            ->latest()
            ->get();

        $this->selectConversation($conv->id);
}

    public function selectConversation($id)
    {
        $conv = $this->conversationsQuery()->findOrFail($id);
        $this->activeConversationId = $conv->id;
        $this->messages = $conv->messages()->orderBy('created_at')->get();
    }

    public function sendMessage()
    {
        $validated = $this->validate([
            'newMessage' => 'required|string|max:5000',
            'activeConversationId' => 'required|integer',
        ]);

        $rateLimitKey = 'grow-ai-assistant:' . auth()->id();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 10)) {
            $this->addError('newMessage', 'تعداد درخواست‌ها بیش از حد مجاز است. کمی بعد دوباره تلاش کنید.');
            return;
        }
        RateLimiter::hit($rateLimitKey, 60);

        $conv = $this->conversationsQuery()->findOrFail($validated['activeConversationId']);
        $conv->messages()->create([
            'role' => 'user',
            'content' => $validated['newMessage'],
        ]);

        $this->newMessage = '';
        $this->isLoading = true;
        $this->selectConversation($conv->id);

        $apiMessages = [[
            'role' => 'system',
            'content' => 'شما دستیار هوشمند GROW هستید. به فارسی، کوتاه و مفید پاسخ دهید.',
        ]];

        $recentMessages = $conv->messages()->latest()->take(10)->get()->reverse();
        foreach ($recentMessages as $message) {
            $apiMessages[] = [
                'role' => $message->role,
                'content' => $message->content,
            ];
        }

        $responseText = app(OllamaService::class)->generateResponse($apiMessages);
        $conv->messages()->create([
            'role' => 'assistant',
            'content' => $responseText,
        ]);

        $this->isLoading = false;
        $this->selectConversation($conv->id);
    }

    public function render()
    {
        return view('livewire.ai-assistant');
    }
}
