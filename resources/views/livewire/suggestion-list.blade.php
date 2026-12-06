<div class="max-w-5xl mx-auto">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">برنامه پیشنهادی هوشمند</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">پیشنهادات هوشمند و ایده‌های شخصی خود برای رشد را اینجا مدیریت کنید.</p>
        </div>
        <button wire:click="openModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-2xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            پیشنهاد جدید
        </button>
    </div>

    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.500ms class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-4 rounded-2xl mb-6 flex justify-between items-center">
            {{ session('success') }}
            <button @click="show = false" class="text-green-700 hover:text-green-900"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- ستون اصلی: پیشنهادهای هوشمند بر اساس اهداف -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-3xl border border-white/60 dark:border-white/5 shadow-sm p-6 md:p-8">
                <div class="flex items-center gap-3 mb-6 border-b border-gray-100 dark:border-white/5 pb-4">
                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 dark:text-white text-lg">پیشنهاد بر اساس اهداف شما</h3>
                        <p class="text-xs text-indigo-500 font-medium">تولید شده توسط سیستم</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse($goals as $index => $goal)
                        <div class="flex gap-4 p-4 rounded-2xl border border-gray-100 dark:border-white/5 hover:bg-white/50 dark:hover:bg-white/5 transition-all">
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-xs">
                                    {{ $index + 1 }}
                                </div>
                                @if(!$loop->last)
                                    <div class="w-0.5 h-full bg-gray-200 dark:bg-gray-700 mt-2"></div>
                                @endif
                            </div>
                            <div class="flex-1 pb-2">
                                <h4 class="font-bold text-gray-800 dark:text-gray-200 text-sm mb-1">گام عملی برای: {{ $goal->title }}</h4>
                                <p class="text-xs text-gray-500 leading-relaxed">برای پیشرفت در این هدف، پیشنهاد می‌شود ۳۰ دقیقه زمان متمرکز اختصاص دهید.</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6">
                            <p class="text-sm text-gray-500">هنوز هدفی ثبت نکرده‌اید تا پیشنهاد بسازیم.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- ستون کناری: پیشنهادهای شخصی -->
        <div class="lg:col-span-1 space-y-4">
            <h3 class="font-bold text-gray-900 dark:text-white text-lg mb-4">پیشنهادهای شخصی</h3>
            
            @forelse($suggestions as $suggestion)
                <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl p-5 rounded-3xl border border-white/60 dark:border-white/5 shadow-sm relative group" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <button wire:click="deleteSuggestion({{ $suggestion->id }})" wire:confirm="حذف شود؟" class="absolute top-3 left-3 opacity-0 group-hover:opacity-100 p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                    <div class="pr-8">
                        <span class="text-[10px] px-2 py-1 rounded-md mb-2 inline-block
                            {{ $suggestion->timeframe === 'daily' ? 'bg-blue-50 text-blue-600' : ($suggestion->timeframe === 'weekly' ? 'bg-purple-50 text-purple-600' : 'bg-orange-50 text-orange-600') }}">
                            {{ $suggestion->timeframe === 'daily' ? 'روزانه' : ($suggestion->timeframe === 'weekly' ? 'هفتگی' : 'ماهانه') }}
                        </span>
                        <h4 class="font-bold text-gray-800 dark:text-gray-200 text-sm">{{ $suggestion->title }}</h4>
                        @if($suggestion->description)
                            <p class="text-xs text-gray-500 mt-2">{{ $suggestion->description }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-8 bg-gray-50/50 dark:bg-white/5 rounded-2xl border border-gray-100 dark:border-white/5">
                    <p class="text-sm text-gray-500">هنوز پیشنهاد شخصی ندارید.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm" wire:click="closeModal"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="bg-white dark:bg-[#151b2b] rounded-3xl p-6 w-full max-w-lg border border-white/60 dark:border-white/10">
                <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-white">ساخت پیشنهاد جدید</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">عنوان پیشنهاد</label>
                        <input type="text" wire:model="title" class="w-full bg-gray-50 dark:bg-black/20 border border-gray-200 dark:border-white/10 rounded-xl px-4 py-2 text-sm dark:text-white" placeholder="مثلاً: پیاده‌روی صبحگاهی">
                        @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">توضیحات (اختیاری)</label>
                        <textarea wire:model="description" rows="2" class="w-full bg-gray-50 dark:bg-black/20 border border-gray-200 dark:border-white/10 rounded-xl px-4 py-2 text-sm dark:text-white"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">بازه زمانی</label>
                        <select wire:model="timeframe" class="w-full bg-gray-50 dark:bg-black/20 border border-gray-200 dark:border-white/10 rounded-xl px-4 py-2 text-sm dark:text-white">
                            <option value="daily">روزانه</option>
                            <option value="weekly">هفتگی</option>
                            <option value="monthly">ماهانه</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <button wire:click="closeModal" class="px-4 py-2 text-sm text-gray-500">انصراف</button>
                    <button wire:click="saveSuggestion" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-bold">ذخیره</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>