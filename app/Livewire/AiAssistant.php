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

        $user = auth()->user();
        $workspace = $user->workspaces()->first();
        $firstName = explode(' ', $user->name)[0];
        
        $context = "نام کاربر: {$user->name}\n";

        if ($workspace) {
            $goals = $workspace->goals()->latest()->take(5)->get();
            if ($goals->isNotEmpty()) {
                $context .= "اهداف: ";
                foreach ($goals as $goal) {
                    $context .= "[{$goal->title} ({$goal->progress}% پیشرفت)], ";
                }
                $context .= "\n";
            }

            $habits = $workspace->habits()->take(5)->get();
            if ($habits->isNotEmpty()) {
                $context .= "عادت‌ها: ";
                foreach ($habits as $habit) {
                    $context .= "[{$habit->name}], ";
                }
                $context .= "\n";
            }
            
            $lastReview = $workspace->reviews()->where('user_id', $user->id)->latest()->first();
            if ($lastReview) {
                $context .= "آخرین مرور: " . implode(' | ', $lastReview->answers ?? []) . "\n";
            }
        }

        $promptForAI = "اطلاعات دیتابیس من این است:\n{$context}\n\nسوال من: {$userText}\n\n(لطفاً با اسم کوچک من یعنی {$firstName} جواب بده و از اطلاعات بالا استفاده کن. اگر اطلاعاتی نداری نگو نداری، همین اطلاعات رو تحلیل کن.)";

        $apiMessages = [
            ['role' => 'system', 'content' => 'شما دستیار هوشمند GROW هستید. به فارسی روان، صمیمی و کوتاه پاسخ دهید.']
        ];

        $recentMessages = $conv->messages()->latest()->take(10)->get()->reverse();
        foreach ($recentMessages as $msg) {
            if ($msg->id == $conv->messages()->latest()->first()->id && $msg->role === 'user') {
                // پیام آخر کاربر رو با اطلاعات جایگزین کن
                $apiMessages[] = ['role' => 'user', 'content' => $promptForAI];
            } else {
                $apiMessages[] = ['role' => $msg->role, 'content' => $msg->content];
            }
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