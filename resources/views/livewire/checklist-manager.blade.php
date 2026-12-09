<div>
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">چک‌لیست‌ها</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">روتین‌های روزانه، هفتگی و ماهانه خود را مدیریت کنید.</p>
    </div>

    <!-- تب‌ها -->
    <div class="flex gap-2 mb-6 bg-white/50 dark:bg-white/5 p-1.5 rounded-2xl w-fit border border-white/50 dark:border-white/10 backdrop-blur-md shadow-sm">
        <button wire:click="setTimeframe('daily')" class="px-6 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $timeframe === 'daily' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-white/30' }}">روزانه</button>
        <button wire:click="setTimeframe('weekly')" class="px-6 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $timeframe === 'weekly' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-white/30' }}">هفتگی</button>
        <button wire:click="setTimeframe('monthly')" class="px-6 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $timeframe === 'monthly' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-white/30' }}">ماهانه</button>
    </div>

    <!-- کانتینر چک‌لیست -->
    <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-3xl border border-white/60 dark:border-white/5 shadow-sm overflow-hidden" wire:key="tf-{{ $timeframe }}">
        
        <!-- هدر چک‌لیست -->
        <div class="p-5 border-b border-white/40 dark:border-white/5 bg-gray-50/50 dark:bg-black/20 flex items-center justify-between">
            <h3 class="font-bold text-gray-800 dark:text-gray-200">
                روتین {{ $timeframe === 'daily' ? 'روزانه' : ($timeframe === 'weekly' ? 'هفتگی' : 'ماهانه') }}
            </h3>
            @if($totalCount > 0)
                <span class="text-xs text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-500/10 px-2.5 py-1 rounded-md font-medium">
                    {{ $completedCount }} از {{ $totalCount }}
                </span>
            @endif
        </div>

        <!-- لیست آیتم‌ها -->
        <div class="divide-y divide-gray-100/50 dark:divide-white/5">
            @forelse($items as $item)
                <div class="flex items-center gap-4 p-4 hover:bg-white/50 dark:hover:bg-white/5 transition-colors group" wire:key="item-{{ $item->id }}" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <input
                        type="checkbox"
                        wire:change="toggleItem({{ $item->id }})"
                        {{ $item->is_completed ? 'checked' : '' }}
                        class="w-5 h-5 text-indigo-600 rounded-lg border-gray-300 focus:ring-indigo-500 bg-white/50 dark:bg-black/20 cursor-pointer"
                    >
                
                    <span class="text-sm flex-1 transition-colors {{ $item->is_completed ? 'text-gray-400 line-through dark:text-gray-500' : 'text-gray-700 dark:text-gray-300 font-medium' }}">
                        {{ $item->content }}
                    </span>
                    
                    <button wire:click="deleteItem({{ $item->id }})" class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-red-500 transition-all p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
            @empty
                <div class="p-8 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">هنوز آیتمی به این چک‌لیست اضافه نشده است.</p>
                </div>
            @endforelse

            <!-- اینپوت اضافه کردن سریع -->
            <form wire:submit.prevent="addItem" class="p-3 bg-gray-50/30 dark:bg-black/10">
                <div class="relative">
                    <input type="text" wire:model="newItemContent" placeholder="+ افزودن مورد جدید (Enter بزنید)..." class="w-full bg-transparent border-none px-4 py-2.5 text-sm focus:ring-0 text-gray-700 dark:text-gray-200 placeholder-gray-400 outline-none font-medium">
                    @error('newItemContent') <span class="text-red-500 text-xs px-4 block mt-1 animate-shake">{{ $message }}</span> @enderror
                </div>
            </form>
        </div>
    </div>
</div>