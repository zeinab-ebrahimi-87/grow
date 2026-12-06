<div class="max-w-5xl mx-auto">
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">دستاوردها</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">نقاط عطف و موفقیت‌های خود را جشن بگیرید.</p>
        </div>
        <div class="bg-white/60 dark:bg-white/5 backdrop-blur-md border border-white/50 dark:border-white/10 py-2 px-4 rounded-2xl flex items-center gap-2 shadow-sm">
            <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
            <span class="text-sm font-bold text-gray-800 dark:text-gray-200">{{ $totalPoints }} امتیاز</span>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
        @forelse($achievements as $ach)
            @php $isUnlocked = in_array($ach->id, $unlockedIds); @endphp
            
            <div class="relative p-6 rounded-3xl border flex flex-col items-center text-center transition-all duration-300 
                {{ $isUnlocked 
                    ? 'bg-white/70 dark:bg-[#151b2b]/80 border-white/60 dark:border-white/5 shadow-sm hover:shadow-xl hover:-translate-y-1' 
                    : 'bg-gray-50/50 dark:bg-white/5 border-transparent opacity-60 grayscale' }}">
                
                @if($isUnlocked)
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-400/20 to-transparent rounded-3xl pointer-events-none"></div>
                @endif

                <div class="w-20 h-20 rounded-full flex items-center justify-center mb-4 relative z-10 
                    {{ $isUnlocked ? 'bg-indigo-50 dark:bg-indigo-500/20 text-indigo-500' : 'bg-gray-200 dark:bg-gray-700 text-gray-400' }}">
                    
                    @if($ach->icon === 'flag')
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path></svg>
                    @elseif($ach->icon === 'sparkles')
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    @elseif($ach->icon === 'fire')
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"></path></svg>
                    @else
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    @endif
                </div>
                
                <h3 class="font-bold text-gray-900 dark:text-white text-sm mb-1 z-10">{{ $ach->title }}</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 z-10">{{ $ach->description }}</p>
                
                @if(!$isUnlocked)
                    <div class="mt-3 text-[10px] font-bold text-gray-400 bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded-md">قفل شده</div>
                @else
                    <div class="mt-3 text-[10px] font-bold text-indigo-600 bg-indigo-50 dark:bg-indigo-900/30 px-2 py-1 rounded-md">کسب شده</div>
                @endif
            </div>
        @empty
            <!-- حالت خالی -->
            <div class="col-span-2 md:col-span-4 text-center py-16 bg-white/50 dark:bg-white/5 rounded-3xl border border-white/50 dark:border-white/10">
                <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4 animate-bounce-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">هنوز دستاوردی تعریف نشده است</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm">در حال آماده‌سازی مدال‌ها و چالش‌های جدید برای شما هستیم.</p>
            </div>
        @endforelse
    </div>
</div>