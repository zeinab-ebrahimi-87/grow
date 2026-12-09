<div class="max-w-6xl mx-auto h-[calc(100vh-8rem)] flex gap-6 relative" x-data="{ mobileSidebar: false }" @close-mobile-sidebar.window="mobileSidebar = false">
    
    <!-- سایدبار (برای دسکتاپ ثابت، برای موبایل کشویی) -->
    <div :class="mobileSidebar ? 'translate-x-0' : 'translate-x-full md:translate-x-0'" 
         class="fixed inset-y-0 right-0 z-50 w-64 bg-white dark:bg-[#151b2b] md:bg-white/70 md:dark:bg-[#151b2b]/80 backdrop-blur-xl md:rounded-3xl border-l md:border border-white/60 dark:border-white/5 shadow-2xl md:shadow-sm flex flex-col overflow-hidden transition-transform duration-300 md:relative md:translate-x-0 h-full md:h-auto shrink-0">
        
        <div class="p-4 border-b border-white/40 dark:border-white/5 flex justify-between items-center">
            <button wire:click="createNewConversation" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30 flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                گفتگوی جدید
            </button>
            <!-- دکمه بستن در موبایل -->
            <button @click="mobileSidebar = false" class="md:hidden mr-3 p-2 text-gray-500 hover:bg-gray-100 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <div class="flex-1 overflow-y-auto p-2 space-y-1 custom-scrollbar">
            @foreach($conversations as $conv)
                <div class="relative flex items-center group">
                    <button wire:click="selectConversation({{ $conv->id }})" class="w-full text-right pl-10 pr-3 py-2.5 rounded-xl text-sm transition-all {{ $activeConversationId === $conv->id ? 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 font-bold' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5' }}">
                        <div class="truncate">{{ $conv->title }}</div>
                    </button>
                    
                    <button wire:click="deleteConversation({{ $conv->id }})" wire:confirm="آیا از حذف این گفتگو مطمئن هستید؟" class="absolute left-2 p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-all opacity-100 md:opacity-0 md:group-hover:opacity-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    <!-- بک‌گراند تیره برای موبایل (وقتی سایدبار بازه) -->
    <div x-show="mobileSidebar" @click="mobileSidebar = false" x-transition.opacity class="fixed inset-0 bg-gray-900/50 z-40 md:hidden" style="display: none;"></div>

    <!-- بخش اصلی چت -->
    <div class="flex-1 bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-3xl border border-white/60 dark:border-white/5 shadow-sm flex flex-col overflow-hidden w-full">
        
        <!-- هدر چت -->
        <div class="p-4 border-b border-white/40 dark:border-white/5 flex items-center justify-between bg-gray-50/50 dark:bg-black/20 shrink-0">
            <div class="flex items-center gap-3">
                <!-- دکمه باز کردن منو در موبایل -->
                <button @click="mobileSidebar = true" class="md:hidden p-2 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-white/10 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 dark:text-gray-200">GROW AI</h3>
                    <p class="text-xs text-green-500 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> آنلاین و آماده</p>
                </div>
            </div>
        </div>

        <!-- پیام‌ها -->
        <div class="flex-1 p-6 overflow-y-auto space-y-6 bg-transparent flex flex-col custom-scrollbar" id="chat-container">
            @forelse($messages as $msg)
                @if($msg->role === 'user')
                    <div class="flex gap-3 flex-row-reverse" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                        <div class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-600 flex items-center justify-center shrink-0">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="bg-indigo-600 p-4 rounded-2xl rounded-tl-none text-white text-sm max-w-[85%] shadow-md">
                            {{ $msg->content }}
                        </div>
                    </div>
                @else
                    <div class="flex gap-3" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded-2xl rounded-tr-none text-gray-800 dark:text-gray-200 text-sm max-w-[85%] leading-relaxed shadow-sm prose prose-sm dark:prose-invert prose-p:leading-relaxed prose-pre:bg-gray-900">
                            {!! Str::markdown($msg->content) !!}
                        </div>
                    </div>
                @endif
            @empty
                <div class="flex-1 flex flex-col items-center justify-center text-gray-400">
                    <div class="w-20 h-20 bg-indigo-50 dark:bg-indigo-500/10 rounded-full flex items-center justify-center mb-4 text-indigo-500">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                    <p class="text-sm">چطور می‌توانم امروز به شما کمک کنم؟</p>
                </div>
            @endforelse
            
            @if($isLoading)
                <div class="flex gap-3">
                    <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded-2xl rounded-tr-none flex items-center gap-1.5 shadow-sm">
                        <span class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce"></span>
                        <span class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></span>
                        <span class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></span>
                    </div>
                </div>
            @endif
            <div id="chat-end"></div>
        </div>

        <!-- اینپوت چت -->
        <div class="p-4 border-t border-white/40 dark:border-white/5 bg-white/50 dark:bg-black/20 shrink-0">
            <form wire:submit.prevent="sendMessage" class="relative flex items-end gap-3">
                <div class="relative flex-1">
                    <textarea 
                        wire:model="newMessage" 
                        rows="1"
                        placeholder="پیامی بنویسید..." 
                        class="w-full bg-white/80 dark:bg-[#0b0f19]/80 border border-white/60 dark:border-white/10 rounded-3xl pr-4 pl-12 py-3.5 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none transition-all placeholder-gray-400 shadow-inner resize-none overflow-hidden"
                        x-data="{ resize() { $el.style.height = 'auto'; $el.style.height = $el.scrollHeight + 'px'; } }"
                        x-init="resize()"
                        @input="resize()"
                        {{ $isLoading ? 'disabled' : '' }}
                    ></textarea>
                </div>

                <button type="submit" 
                        class="shrink-0 w-12 h-12 flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl transition-all duration-300 shadow-lg shadow-indigo-500/30 hover:scale-105 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100" 
                        {{ $isLoading ? 'disabled' : '' }}>
                    <span wire:loading.remove wire:target="sendMessage">
                        <svg class="w-5 h-5 transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </span>
                    <span wire:loading wire:target="sendMessage">
                        <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </span>
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
            const chatEnd = document.getElementById('chat-end');
            if(chatEnd) chatEnd.scrollIntoView();
        });
        Livewire.on('scroll-to-bottom', () => {
            const chatEnd = document.getElementById('chat-end');
            if(chatEnd) chatEnd.scrollIntoView({ behavior: 'smooth' });
        });
    </script>
</div>