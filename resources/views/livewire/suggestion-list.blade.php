<div class="max-w-4xl mx-auto">
    <!-- هدر صفحه -->
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">برنامه پیشنهادی هوشمند</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">بر اساس وضعیت فعلی شما، بهترین اقدامات برای امروز پیشنهاد می‌شود.</p>
        </div>
        
        <!-- دکمه تولید پیشنهاد جدید -->
        <button wire:click="generateSuggestion" 
                wire:loading.attr="disabled" 
                wire:target="generateSuggestion"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-2xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30 flex items-center gap-2 disabled:opacity-50">
            
            <span wire:loading.remove wire:target="generateSuggestion" class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                تولید پیشنهاد جدید
            </span>
            
            <span wire:loading wire:target="generateSuggestion" class="flex items-center gap-2">
                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                در حال تحلیل...
            </span>
        </button>
    </div>

    <!-- کارت‌های پیشنهاد -->
    <div class="space-y-4">
        @forelse($suggestions as $index => $suggestion)
            <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-3xl border border-white/60 dark:border-white/5 shadow-sm p-6 relative overflow-hidden" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/5 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
                
                <div class="flex gap-4 relative z-10">
                    <div class="w-10 h-10 shrink-0 rounded-2xl bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold">
                        {{ $index + 1 }}
                    </div>
                    <div class="prose prose-sm dark:prose-invert prose-p:leading-relaxed max-w-none mt-1">
                        {!! str_replace(['**', '*'], ['<strong>', '</strong>'], e($suggestion)) !!}
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-10 bg-gray-50/50 dark:bg-white/5 rounded-3xl border border-gray-100 dark:border-white/5">
                <p class="text-sm text-gray-500">هنوز پیشنهادی تولید نشده است. روی دکمه «تولید پیشنهاد جدید» کلیک کنید.</p>
            </div>
        @endforelse
    </div>
</div>