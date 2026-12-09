<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Conversation;
use App\Services\LlamaService; 
use Illuminate\Support\Str;

class AiAssistant extends Component
{
    public $conversations;
    public $activeConversationId;
    public $messages = [];
    public $newMessage = '';
    public $isLoading = false;

    public function mount()
    {
        $this->conversations = Conversation::where('user_id', auth()->id())->latest()->get();
        
        if ($this->conversations->isEmpty()) {
            $this->createNewConversation();
        } else {
            $this->selectConversation($this->conversations->first()->id);
        }
    }

    public function createNewConversation()
    {
        $conv = Conversation::create([
            'user_id' => auth()->id(),
            'title' => 'گفتگوی جدید',
        ]);
        
        $this->conversations = Conversation::where('user_id', auth()->id())->latest()->get();
        $this->selectConversation($conv->id);
        
        $this->dispatch('close-mobile-sidebar');
    }

    public function selectConversation($id)
    {
        $this->activeConversationId = $id;
        $conv = Conversation::find($id);
        $this->messages = $conv->messages()->orderBy('created_at')->get();
        
        $this->dispatch('close-mobile-sidebar');
        $this->dispatch('scroll-to-bottom');
    }
    
    public function deleteConversation($id)
    {
        $conv = Conversation::where('user_id', auth()->id())->findOrFail($id);
        $conv->delete(); 

        $this->conversations = Conversation::where('user_id', auth()->id())->latest()->get();

        if ($this->activeConversationId == $id) {
            if ($this->conversations->isEmpty()) {
                $this->createNewConversation();
            } else {
                $this->selectConversation($this->conversations->first()->id);
            }
        }
        
        session()->flash('success', 'گفتگو حذف شد!');
    }
    
    public function sendMessage()
    {
        if (trim($this->newMessage) === '' || !$this->activeConversationId) return;

        $conv = Conversation::find($this->activeConversationId);

        $conv->messages()->create([
            'role' => 'user',
            'content' => $this->newMessage,
        ]);
        
        $userText = $this->newMessage;
        $this->newMessage = '';
        $this->isLoading = true;
        
        if ($conv->messages()->where('role', 'user')->count() == 1) {
            $conv->update(['title' => Str::limit($userText, 30)]);
            $this->conversations = Conversation::where('user_id', auth()->id())->latest()->get();
        }
        
        $this->selectConversation($this->activeConversationId);

        $apiMessages = [
            ['role' => 'system', 'content' => 'شما "دستیار GROW" هستید. شما باید فقط و فقط به زبان فارسی روان و بدون غلط املایی پاسخ دهید. پاسخ‌ها باید کوتاه، مفید و با لحنی صمیمی باشند. از کلمات انگلیسی استفاده نکنید مگر اینکه اصطلاح فنی باشد.']
        ];

        $recentMessages = $conv->messages()->latest()->take(10)->get()->reverse();
        foreach ($recentMessages as $msg) {
            $apiMessages[] = [
                'role' => $msg->role,
                'content' => $msg->content
            ];
        }

        $aiService = new LlamaService();
        $responseText = $aiService->generateResponse($apiMessages);
        
        $conv->messages()->create([
            'role' => 'assistant',
            'content' => $responseText,
        ]);

        $this->isLoading = false;
        $this->selectConversation($this->activeConversationId);
        
        $this->dispatch('scroll-to-bottom');
    }

    public function render()
    {
        return view('livewire.ai-assistant');
    }
}