<div class="max-w-5xl mx-auto h-[calc(100vh-8rem)] flex flex-col">
    <div class="mb-6 shrink-0">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight flex items-center gap-3">
            <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            دستیار هوشمند
        </h1>
        <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">تحلیل عملکرد، پیشنهادات و پاسخ به سوالات شما.</p>
    </div>

    <div class="flex-1 grid grid-cols-1 lg:grid-cols-3 gap-6 overflow-hidden">
        <!-- بخش چت -->
        <div class="lg:col-span-2 bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-3xl border border-white/60 dark:border-white/5 shadow-[0_8px_30px_rgb(0,0,0,0.04)] flex flex-col h-full overflow-hidden">
            <!-- هدر چت -->
            <div class="p-4 border-b border-white/40 dark:border-white/5 flex items-center gap-3 bg-gray-50/50 dark:bg-black/20 shrink-0">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 dark:text-gray-200">GROW AI</h3>
                    <p class="text-xs text-green-500 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> آنلاین و آماده</p>
                </div>
            </div>
            
            <!-- پیام‌ها -->
            <div class="flex-1 p-6 overflow-y-auto space-y-6 bg-transparent flex flex-col" id="chat-container">
                @foreach($messages as $msg)
                    @if($msg['role'] === 'ai')
                        <div class="flex gap-4" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl rounded-tr-none border border-gray-100 dark:border-white/5 text-sm text-gray-700 dark:text-gray-300 shadow-sm leading-relaxed max-w-[85%]">
                                {{ $msg['content'] }}
                            </div>
                        </div>
                    @else
                        <div class="flex gap-4 flex-row-reverse" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                            <div class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300 flex items-center justify-center shrink-0">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div class="bg-indigo-600 p-4 rounded-2xl rounded-tl-none text-white shadow-md text-sm leading-relaxed max-w-[85%]">
                                {{ $msg['content'] }}
                            </div>
                        </div>
                    @endif
                @endforeach
                <div id="chat-end"></div>
            </div>

            <!-- اینپوت چت -->
            <div class="p-4 border-t border-white/40 dark:border-white/5 bg-white/50 dark:bg-black/20 shrink-0">
                <form wire:submit.prevent="sendMessage" class="relative flex items-center">
                    <input type="text" wire:model="newMessage" placeholder="سوالی از دستیار بپرس..." class="w-full bg-white/60 dark:bg-white/5 border border-white/50 dark:border-white/10 rounded-2xl pr-4 pl-12 py-3.5 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none transition-all placeholder-gray-400 shadow-inner">
                    <button type="submit" class="absolute left-2 p-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-colors shadow-md">
                        <svg class="w-5 h-5 transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- بخش بینش‌ها -->
        <div class="space-y-4 overflow-y-auto pr-1">
            <!-- کارت گرادیانت -->
            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 p-6 rounded-3xl text-white shadow-lg relative overflow-hidden" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-10 -mt-10"></div>
                <h3 class="font-bold mb-3 flex items-center gap-2 relative z-10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg> 
                    بینش هفته
                </h3>
                <p class="text-sm text-indigo-50 leading-relaxed relative z-10">شما ۸۵٪ از وظایف برنامه‌ریزی شده این هفته را تکمیل کرده‌اید. عملکرد شما ۱۲٪ بهتر از هفته قبل بوده است!</p>
            </div>

            <!-- کارت‌های بینش -->
            <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl p-5 rounded-3xl border border-white/60 dark:border-white/5 shadow-sm" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                <h3 class="font-bold text-gray-900 dark:text-white mb-2 text-sm flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    پیشنهاد بهبود
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed">به نظر می‌رسد بیشترین کارهای مهم را در ساعات صبح انجام می‌دهید. سعی کنید کارهای سنگین‌تر را قبل از ظهر برنامه‌ریزی کنید.</p>
            </div>
        </div>
    </div>

    <script>
        // اسکرول خودکار به آخر چت
        document.addEventListener('livewire:initialized', () => {
            const chatEnd = document.getElementById('chat-end');
            if(chatEnd) chatEnd.scrollIntoView();
        });
        Livewire.hook('morph.updated', ({ el, component }) => {
            const chatEnd = document.getElementById('chat-end');
            if(chatEnd) chatEnd.scrollIntoView({ behavior: 'smooth' });
        });
    </script>
</div>