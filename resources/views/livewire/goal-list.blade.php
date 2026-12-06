<div>
    <!-- هدر صفحه -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">اهداف من</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">اهداف، ایده‌آل‌ها، کارها و خروجی‌های شما در یک نگاه.</p>
        </div>
        <button wire:click="openModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-2xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            هدف جدید
        </button>
    </div>

    <!-- پیام‌ها -->
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.500ms class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-4 rounded-2xl mb-6 flex justify-between items-center">
            {{ session('success') }}
            <button @click="show = false" class="text-green-700 hover:text-green-900"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 p-4 rounded-2xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <!-- گرید کارت‌های اهداف -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($goals as $goal)
            <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl p-6 rounded-3xl border border-white/60 dark:border-white/5 shadow-sm flex flex-col hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group relative" 
                 x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                
                <!-- منوی سه نقطه -->
                <div class="absolute top-4 left-4 z-20" x-data="{ open: false }" @click.away="open = false">
                    <button @click="open = !open" class="p-1.5 text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-white/10 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                    </button>
                    <div x-show="open" x-transition.opacity class="absolute left-0 mt-1 w-32 bg-white dark:bg-[#151b2b] rounded-xl shadow-lg border border-gray-100 dark:border-white/10 py-1 z-30 overflow-hidden">
                        <button wire:click="editGoal({{ $goal->id }})" class="w-full text-right px-4 py-2 text-xs text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/5 flex items-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            ویرایش
                        </button>
                        <button wire:click="deleteGoal({{ $goal->id }})" wire:confirm="آیا از حذف این هدف مطمئن هستید؟" class="w-full text-right px-4 py-2 text-xs text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 flex items-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            حذف
                        </button>
                    </div>
                </div>

                <div class="flex justify-between items-start mb-4 pl-8">
                    <div class="flex items-center gap-3">
                        <!-- آیکون هدف با رنگ داینامیک -->
                        <div class="p-3 rounded-2xl group-hover:scale-110 transition-transform duration-300
                            {{ $goal->status === 'completed' ? 'bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400' : 
                               ($goal->status === 'postponed' ? 'bg-yellow-50 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400' : 
                               'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400') }}">
                            @if($goal->status === 'completed')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @elseif($goal->status === 'postponed')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @else
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            @endif
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 dark:text-white text-lg">{{ $goal->title }}</h3>
                            <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ $goal->target_date ?? 'بدون تاریخ' }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-auto">
                    <!-- درصد پیشرفت -->
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-xs font-bold text-gray-700 dark:text-gray-300">پیشرفت</span>
                        <span class="text-sm font-extrabold
                            {{ $goal->status === 'completed' ? 'text-green-600 dark:text-green-400' : 
                               ($goal->status === 'postponed' ? 'text-yellow-600 dark:text-yellow-400' : 
                               'text-indigo-600 dark:text-indigo-400') }}">
                            {{ $goal->progress }}%
                        </span>
                    </div>
                    
                    <!-- اسلایدر و نوار پیشرفت یکپارچه و مدرن -->
                    <div class="relative w-full h-2 mb-4 group/slider">
                        <!-- بک‌گراند نوار -->
                        <div class="absolute top-0 left-0 w-full h-full bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                            <!-- بخش پر شده با گرادیانت -->
                            <div class="h-full rounded-full transition-all duration-300 ease-out
                                {{ $goal->status === 'completed' ? 'bg-gradient-to-r from-green-400 to-green-500' : 
                                   ($goal->status === 'postponed' ? 'bg-gradient-to-r from-yellow-400 to-yellow-500' : 
                                   'bg-gradient-to-r from-indigo-400 to-indigo-500') }}" 
                                style="width: {{ $goal->progress }}%">
                            </div>
                        </div>
                        
                        <!-- اسلایدر نامرئی روی نوار -->
                        <input type="range" 
                               wire:change="updateProgress({{ $goal->id }}, $event.target.value)" 
                               min="0" max="100" step="5" 
                               value="{{ $goal->progress }}"
                               class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                               
                        <!-- دستگیره سفارشی (شبیه به یک دکمه گرد) -->
                        <div class="absolute top-1/2 -translate-y-1/2 w-4 h-4 bg-white dark:bg-gray-900 border-2 rounded-full shadow-md pointer-events-none transition-all duration-300
                            {{ $goal->status === 'completed' ? 'border-green-500' : 
                               ($goal->status === 'postponed' ? 'border-yellow-500' : 
                               'border-indigo-500') }}"
                            style="right: calc({{ $goal->progress }}% - 8px);">
                        </div>
                    </div>
                    
                    <!-- منوی انتخاب وضعیت -->
                    <div class="flex items-center justify-between">
                        <select wire:change="updateStatus({{ $goal->id }}, $event.target.value)" 
                                class="text-[10px] font-bold rounded-lg border px-2 py-1.5 cursor-pointer outline-none transition-colors
                                {{ $goal->status === 'completed' ? 'bg-green-50 dark:bg-green-900/20 text-green-600 border-green-200 dark:border-green-900/30' : 
                                   ($goal->status === 'postponed' ? 'bg-yellow-50 dark:bg-yellow-900/20 text-yellow-600 border-yellow-200 dark:border-yellow-900/30' : 
                                   'bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 border-indigo-200 dark:border-indigo-900/30') }}">
                            <option value="in_progress" {{ $goal->status === 'in_progress' ? 'selected' : '' }}>در حال انجام</option>
                            <option value="completed" {{ $goal->status === 'completed' ? 'selected' : '' }}>تکمیل شده</option>
                            <option value="postponed" {{ $goal->status === 'postponed' ? 'selected' : '' }}>به تعویق افتاده</option>
                        </select>

                        <!-- آیکون وضعیت -->
                        @if($goal->status === 'completed')
                            <span class="text-green-500 bg-green-50 dark:bg-green-900/20 p-1.5 rounded-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></span>
                        @elseif($goal->status === 'postponed')
                            <span class="text-yellow-500 bg-yellow-50 dark:bg-yellow-900/20 p-1.5 rounded-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></span>
                        @else
                            <span class="text-indigo-500 bg-indigo-50 dark:bg-indigo-900/20 p-1.5 rounded-lg"><svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg></span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3 bg-white/50 dark:bg-white/5 p-10 rounded-3xl border border-white/50 dark:border-white/10 text-center animate-fade-in">
                <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4 animate-bounce-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">هنوز هدفی نساخته‌اید</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6 text-sm">اولین هدف خود را تعیین کنید و مسیر رشد را آغاز کنید.</p>
            </div>
        @endforelse
    </div>

    <!-- Modal (پنجره بازشو) -->
    @if($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" wire:click="closeModal"></div>

        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-[#151b2b] text-right shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-white/60 dark:border-white/10">
                <div class="px-6 py-5 border-b border-gray-100 dark:border-white/5">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $editMode ? 'ویرایش هدف' : 'ساخت هدف جدید' }}</h3>
                </div>
                
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">عنوان هدف</label>
                        <input type="text" wire:model="title" class="w-full bg-gray-50 dark:bg-black/20 border border-gray-300 dark:border-white/10 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none" placeholder="مثلاً: یادگیری زبان انگلیسی">
                        @error('title') <span class="text-red-500 text-xs mt-1 block animate-shake">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">توضیحات (اختیاری)</label>
                        <textarea wire:model="description" rows="3" class="w-full bg-gray-50 dark:bg-black/20 border border-gray-300 dark:border-white/10 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none" placeholder="چند خط درباره این هدف..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">تاریخ هدف (اختیاری)</label>
                        <input type="text" wire:model="target_date" class="w-full bg-gray-50 dark:bg-black/20 border border-gray-300 dark:border-white/10 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none" placeholder="مثلاً: ۳۰ آذر ۱۴۰۳">
                    </div>
                </div>
                
                <div class="bg-gray-50 dark:bg-black/20 px-6 py-4 flex items-center justify-end gap-3 rounded-b-3xl border-t border-gray-100 dark:border-white/5">
                    <button wire:click="closeModal" type="button" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-white/5 rounded-xl transition-colors">انصراف</button>
                    <button wire:click="saveGoal" type="button" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5">{{ $editMode ? 'ذخیره تغییرات' : 'ذخیره هدف' }}</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>