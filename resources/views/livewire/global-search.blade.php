<div class="relative w-full max-w-sm hidden sm:block" x-data="{ open: false }" @click.away="open = false">
    <!-- اینپوت جستجو -->
    <div class="relative">
        <input type="text" 
               wire:model.live.debounce.300ms="query" 
               @focus="open = true"
               placeholder="جستجو در GROW..." 
               class="w-full bg-white/50 dark:bg-white/5 border border-white/50 dark:border-white/10 rounded-2xl pr-10 pl-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-gray-200 outline-none transition-all placeholder-gray-400">
        <svg class="w-4 h-4 text-gray-400 absolute right-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
    </div>

    <!-- نتایج جستجو -->
    @if(strlen($query) >= 2)
        <div x-show="open" x-transition.opacity class="absolute top-full mt-2 w-full bg-white/90 dark:bg-[#151b2b]/95 backdrop-blur-xl rounded-2xl border border-white/60 dark:border-white/10 shadow-xl overflow-hidden z-50">
            @if(count($results) > 0)
                <div class="max-h-80 overflow-y-auto p-2">
                    @foreach($results as $result)
                        <a href="{{ $result['url'] }}" wire:click="clearSearch" class="flex items-center gap-3 p-3 rounded-xl hover:bg-indigo-50 dark:hover:bg-white/5 transition-colors group">
                            <div class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-500 flex items-center justify-center shrink-0 group-hover:text-indigo-600 group-hover:bg-white transition-colors">
                                @if($result['icon'] === 'flag')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path></svg>
                                @elseif($result['icon'] === 'calendar')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                @else
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800 dark:text-gray-200 truncate">{{ $result['title'] }}</p>
                                <p class="text-[10px] text-gray-500">{{ $result['type'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center">
                    <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-sm text-gray-500">نتیجه‌ای یافت نشد.</p>
                </div>
            @endif
        </div>
    @endif
</div>