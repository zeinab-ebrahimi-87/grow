<div>
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">عادت‌های من</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">عادت‌های مثبت بساز و زنجیره استمرار رو حفظ کن.</p>
        </div>
        <button wire:click="openModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-2xl text-sm font-bold transition-all duration-300 shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            عادت جدید
        </button>
    </div>

    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.500ms class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-4 rounded-2xl mb-6 flex justify-between items-center">
            {{ session('success') }}
            <button @click="show = false" class="text-green-700 hover:text-green-900"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($habits as $habit)
            @php
                $isCompleted = $habit->today_amount >= $habit->target;
            @endphp

            <div class="backdrop-blur-xl p-6 rounded-3xl border shadow-[0_8px_30px_rgb(0,0,0,0.04)] flex flex-col items-center text-center relative overflow-visible group hover:shadow-xl hover:-translate-y-1 transition-all duration-300
                {{ $isCompleted 
                    ? 'bg-green-50/80 dark:bg-green-900/20 border-green-200 dark:border-green-800' 
                    : 'bg-white/70 dark:bg-[#151b2b]/80 border-white/60 dark:border-white/5' }}" 
                 x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                
                <!-- منوی سه نقطه (ویرایش و حذف) -->
                <div class="absolute top-4 left-4 z-20" x-data="{ open: false }" @click.away="open = false">
                    <button @click="open = !open" class="p-1.5 text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-white/10 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                    </button>
                    <div x-show="open" x-transition.opacity class="absolute left-0 mt-1 w-32 bg-white dark:bg-[#151b2b] rounded-xl shadow-lg border border-gray-100 dark:border-white/10 py-1 z-30 overflow-hidden">
                        <button wire:click="editHabit({{ $habit->id }})" class="w-full text-right px-4 py-2 text-xs text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/5 flex items-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            ویرایش
                        </button>
                        <button wire:click="deleteHabit({{ $habit->id }})" wire:confirm="آیا از حذف این عادت مطمئن هستید؟" class="w-full text-right px-4 py-2 text-xs text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 flex items-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            حذف
                        </button>
                    </div>
                </div>

                <!-- افکت پس‌زمینه -->
                <div class="absolute top-0 right-0 w-32 h-32 rounded-full blur-2xl -mr-10 -mt-10 transition-all
                    {{ $isCompleted ? 'bg-green-500/20' : 'bg-indigo-500/10 group-hover:bg-indigo-500/20' }}"></div>
                
                <!-- دایره پیشرفت -->
                <div class="relative w-28 h-28 mb-4 mt-2">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                        <path class="{{ $isCompleted ? 'text-green-100 dark:text-green-900/50' : 'text-gray-100 dark:text-gray-800' }}" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        <path class="{{ $isCompleted ? 'text-green-500 drop-shadow-[0_0_8px_rgba(34,197,94,0.6)]' : 'text-indigo-500 drop-shadow-[0_0_8px_rgba(99,102,241,0.5)]' }} transition-all duration-1000 ease-out" stroke-dasharray="{{ $habit->progress_percent }}, 100" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        @if($isCompleted)
                            <svg class="w-6 h-6 text-green-500 mb-1 animate-bounce-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        @endif
                        <span class="text-xl font-extrabold {{ $isCompleted ? 'text-green-700 dark:text-green-400' : 'text-gray-900 dark:text-white' }} tracking-tight">{{ $habit->today_amount }}/{{ $habit->target }}</span>
                        <span class="text-[10px] {{ $isCompleted ? 'text-green-600 dark:text-green-500' : 'text-gray-500' }} font-medium mt-0.5">{{ $habit->unit }}</span>
                    </div>
                </div>

                <!-- نام و آیکون -->
                <div class="flex items-center justify-center gap-2 mb-3 w-full px-2">
                    <div class="shrink-0">
                        @if($habit->icon === 'water')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-blue-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        @elseif($habit->icon === 'book')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        @elseif($habit->icon === 'fitness')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-green-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        @elseif($habit->icon === 'sun')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-yellow-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        @elseif($habit->icon === 'moon')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-purple-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                        @elseif($habit->icon === 'food')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-red-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"></path></svg>
                        @elseif($habit->icon === 'work')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-gray-600 dark:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        @elseif($habit->icon === 'music')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-pink-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
                        @elseif($habit->icon === 'time')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-cyan-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        @elseif($habit->icon === 'target')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-orange-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        @elseif($habit->icon === 'leaf')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-emerald-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                        @elseif($habit->icon === 'dumbbell')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h4V4H4v4zm0 12h4v-4H4v4zm12-12h4V4h-4v4zm0 12h4v-4h-4v4zM8 12h8"></path></svg>
                        @elseif($habit->icon === 'wallet')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-amber-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        @elseif($habit->icon === 'briefcase')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-violet-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        @elseif($habit->icon === 'heart')
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-rose-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        @else
                            <svg class="w-5 h-5 {{ $isCompleted ? 'text-green-500' : 'text-teal-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        @endif
                    </div>
                    <h3 class="font-bold {{ $isCompleted ? 'text-green-800 dark:text-green-300' : 'text-gray-900 dark:text-white' }} text-lg truncate">{{ $habit->name }}</h3>
                </div>

                <!-- زنجیره -->
                <p class="text-[11px] px-3 py-1.5 rounded-lg mb-5 font-bold mt-auto
                    {{ $isCompleted ? 'text-green-600 bg-green-100 dark:bg-green-900/30' : 'text-orange-500 bg-orange-50 dark:bg-orange-900/20' }}">
                    زنجیره: {{ $habit->streak }} روز
                </p>
                
                <!-- دکمه ثبت -->
                <button wire:click="logHabit({{ $habit->id }})" class="w-full py-2.5 rounded-xl text-sm font-bold transition-all hover:scale-[1.02] active:scale-95
                    {{ $isCompleted 
                        ? 'bg-green-500 text-white hover:bg-green-600 shadow-lg shadow-green-500/30' 
                        : 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-100 dark:hover:bg-indigo-500/20' }}">
                    {{ $isCompleted ? 'تکمیل شد!' : 'ثبت برای امروز' }}
                </button>
            </div>
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3 xl:col-span-4 bg-white/50 dark:bg-white/5 p-10 rounded-3xl border border-white/50 dark:border-white/10 text-center animate-fade-in">
                <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4 animate-bounce-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">هنوز عادتی نساخته‌اید</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6 text-sm">اولین عادت خود را بسازید و مسیر رشد را آغاز کنید.</p>
            </div>
        @endforelse
    </div>

    <!-- Modal عادت‌ها -->
    <div x-data="{ open: @entangle('showModal') }" x-show="open" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div x-show="open" x-transition.opacity.duration.300ms class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm" wire:click="closeModal"></div>

        <div class="flex min-h-full items-end justify-center p-4 sm:items-center sm:p-0">
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                 class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-[#151b2b] text-right shadow-2xl sm:w-full sm:max-w-lg border border-white/60 dark:border-white/10">
                
                <div class="px-6 py-5 border-b border-gray-100 dark:border-white/5">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $editMode ? 'ویرایش عادت' : 'ساخت عادت جدید' }}</h3>
                </div>
                
                <div class="px-6 py-4 space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">انتخاب آیکون</label>
                        <div class="grid grid-cols-4 sm:grid-cols-8 gap-2">
                            <!-- ۱. آب -->
                            <label class="cursor-pointer" title="نوشیدن آب"><input type="radio" wire:model="icon" value="water" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-blue-500 peer-checked:bg-blue-50 dark:peer-checked:bg-blue-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-blue-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg></div></label>
                            <!-- ۲. کتاب -->
                            <label class="cursor-pointer" title="مطالعه"><input type="radio" wire:model="icon" value="book" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-indigo-500 peer-checked:bg-indigo-50 dark:peer-checked:bg-indigo-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-indigo-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg></div></label>
                            <!-- ۳. ورزش -->
                            <label class="cursor-pointer" title="ورزش"><input type="radio" wire:model="icon" value="fitness" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-green-500 peer-checked:bg-green-50 dark:peer-checked:bg-green-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-green-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg></div></label>
                            <!-- ۴. مدیتیشن -->
                            <label class="cursor-pointer" title="مدیتیشن"><input type="radio" wire:model="icon" value="sun" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-yellow-500 peer-checked:bg-yellow-50 dark:peer-checked:bg-yellow-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-yellow-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div></label>
                            <!-- ۵. خواب -->
                            <label class="cursor-pointer" title="خواب کافی"><input type="radio" wire:model="icon" value="moon" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-purple-500 peer-checked:bg-purple-50 dark:peer-checked:bg-purple-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-purple-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg></div></label>
                            <!-- ۶. تغذیه -->
                            <label class="cursor-pointer" title="تغذیه"><input type="radio" wire:model="icon" value="food" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-red-500 peer-checked:bg-red-50 dark:peer-checked:bg-red-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-red-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"></path></svg></div></label>
                            <!-- ۷. کار عمیق -->
                            <label class="cursor-pointer" title="کار عمیق"><input type="radio" wire:model="icon" value="work" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-gray-700 peer-checked:bg-gray-200 dark:peer-checked:bg-gray-700 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-gray-600 dark:text-gray-300"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></div></label>
                            <!-- ۸. موسیقی -->
                            <label class="cursor-pointer" title="موسیقی"><input type="radio" wire:model="icon" value="music" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-pink-500 peer-checked:bg-pink-50 dark:peer-checked:bg-pink-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-pink-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg></div></label>
                            <!-- ۹. چک‌لیست -->
                            <label class="cursor-pointer" title="عمومی"><input type="radio" wire:model="icon" value="check" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-teal-500 peer-checked:bg-teal-50 dark:peer-checked:bg-teal-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-teal-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div></label>
                            <!-- ۱۰. زمان -->
                            <label class="cursor-pointer" title="زمان"><input type="radio" wire:model="icon" value="time" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-cyan-500 peer-checked:bg-cyan-50 dark:peer-checked:bg-cyan-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-cyan-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div></label>
                            <!-- ۱۱. هدف -->
                            <label class="cursor-pointer" title="هدف"><input type="radio" wire:model="icon" value="target" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-orange-500 peer-checked:bg-orange-50 dark:peer-checked:bg-orange-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-orange-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg></div></label>
                            <!-- ۱۲. رشد -->
                            <label class="cursor-pointer" title="رشد"><input type="radio" wire:model="icon" value="leaf" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-emerald-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg></div></label>
                            <!-- ۱۳. ورزشی -->
                            <label class="cursor-pointer" title="ورزشی"><input type="radio" wire:model="icon" value="dumbbell" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-blue-600 peer-checked:bg-blue-50 dark:peer-checked:bg-blue-600/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-blue-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h4V4H4v4zm0 12h4v-4H4v4zm12-12h4V4h-4v4zm0 12h4v-4h-4v4zM8 12h8"></path></svg></div></label>
                            <!-- ۱۴. مالی -->
                            <label class="cursor-pointer" title="مالی و پس‌انداز"><input type="radio" wire:model="icon" value="wallet" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-amber-500 peer-checked:bg-amber-50 dark:peer-checked:bg-amber-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-amber-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg></div></label>
                            <!-- ۱۵. شغلی -->
                            <label class="cursor-pointer" title="شغلی"><input type="radio" wire:model="icon" value="briefcase" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-violet-500 peer-checked:bg-violet-50 dark:peer-checked:bg-violet-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-violet-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></div></label>
                            <!-- ۱۶. سلامتی -->
                            <label class="cursor-pointer" title="سلامتی"><input type="radio" wire:model="icon" value="heart" class="hidden peer"><div class="p-2 flex items-center justify-center rounded-xl border-2 border-transparent peer-checked:border-rose-500 peer-checked:bg-rose-50 dark:peer-checked:bg-rose-500/20 bg-gray-50 dark:bg-black/20 hover:bg-gray-100 transition-all text-rose-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg></div></label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">نام عادت</label>
                        <input type="text" wire:model="name" class="w-full bg-gray-50 dark:bg-black/20 border border-gray-300 dark:border-white/10 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none" placeholder="مثلاً: مطالعه کتاب">
                        @error('name') <span class="text-red-500 text-xs mt-1 block animate-shake">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">هدف روزانه</label>
                            <input type="number" wire:model="target" min="1" class="w-full bg-gray-50 dark:bg-black/20 border border-gray-300 dark:border-white/10 rounded-xl px-4 py-2.5 text-sm dark:text-white outline-none">
                            @error('target') <span class="text-red-500 text-xs mt-1 block animate-shake">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">واحد</label>
                            <input type="text" wire:model="unit" class="w-full bg-gray-50 dark:bg-black/20 border border-gray-300 dark:border-white/10 rounded-xl px-4 py-2.5 text-sm dark:text-white outline-none" placeholder="مثلاً: صفحه">
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 dark:bg-black/20 px-6 py-4 flex items-center justify-end gap-3 rounded-b-3xl border-t border-gray-100 dark:border-white/5">
                    <button wire:click="closeModal" type="button" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-white/5 rounded-xl transition-colors">انصراف</button>
                    <button wire:click="saveHabit" type="button" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5">{{ $editMode ? 'ذخیره تغییرات' : 'ذخیره عادت' }}</button>
                </div>
            </div>
        </div>
    </div>
</div>