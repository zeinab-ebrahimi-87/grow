@php
    use Carbon\Carbon;
@endphp

<div wire:key="review-form-{{ $timeframe }}-{{ $this->selectedDate }}">
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">مرور و بازبینی</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">تاریخ مورد نظر را انتخاب کنید.</p>
        </div>
    </div>

    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.500ms class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-4 rounded-2xl mb-6 flex justify-between items-center">
            {{ session('success') }}
            <button @click="show = false" class="text-green-700 hover:text-green-900"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
    @endif

    <!-- تب‌های بازه زمانی -->
    <div class="flex gap-2 mb-6 bg-white/50 dark:bg-white/5 p-1.5 rounded-2xl w-fit border border-white/50 dark:border-white/10 backdrop-blur-md shadow-sm">
        <button wire:click="setTimeframe('daily')" class="px-6 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $timeframe === 'daily' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200' }}">روزانه</button>
        <button wire:click="setTimeframe('weekly')" class="px-6 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $timeframe === 'weekly' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200' }}">هفتگی</button>
        <button wire:click="setTimeframe('monthly')" class="px-6 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $timeframe === 'monthly' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200' }}">ماهانه</button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- ستون تقویم -->
        <div class="lg:col-span-1 bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-3xl border border-white/60 dark:border-white/5 shadow-sm p-5 h-fit">
            
            @if($timeframe === 'daily')
                <div class="flex items-center justify-between mb-4">
                    <span class="font-bold text-gray-800 dark:text-gray-200">تقویم ماه جاری</span>
                    <span class="text-xs text-gray-500">{{ \Morilog\Jalali\Jalalian::now()->format('%B %Y') }}</span>
                </div>
                <div class="grid grid-cols-7 gap-1 text-center mb-2">
                    @foreach(['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'] as $day)
                        <div class="text-[10px] font-bold text-gray-400">{{ $day }}</div>
                    @endforeach
                </div>
                <div class="grid grid-cols-7 gap-1">
                    @foreach($calendarDays as $day)
                        @php
                            $dateString = $day->toDateString();
                            $hasReview = in_array($dateString, $reviewDates);
                            $isSelected = $this->selectedDate === $dateString;
                            $jalaliDay = \Morilog\Jalali\Jalalian::fromCarbon($day)->format('d');
                        @endphp
                        <button wire:click="selectDate('{{ $dateString }}')" class="relative flex items-center justify-center h-9 w-full rounded-xl transition-all duration-200 text-xs font-medium {{ $isSelected ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30 scale-110' : 'hover:bg-gray-100 dark:hover:bg-white/10 text-gray-700 dark:text-gray-300' }}">
                            {{ $jalaliDay }}
                            @if($hasReview)
                                <span class="absolute bottom-1 w-1.5 h-1.5 rounded-full {{ $isSelected ? 'bg-white' : 'bg-indigo-500' }}"></span>
                            @endif
                        </button>
                    @endforeach
                </div>

            @elseif($timeframe === 'weekly')
                <div class="flex items-center justify-between mb-4">
                    <span class="font-bold text-gray-800 dark:text-gray-200">هفته‌های ماه جاری</span>
                    <span class="text-xs text-gray-500">{{ \Morilog\Jalali\Jalalian::now()->format('%B %Y') }}</span>
                </div>
                <div class="grid grid-cols-1 gap-2">
                    @foreach($calendarDays as $weekItem)
                        @php
                            $dateString = $weekItem['date']->toDateString();
                            $hasReview = in_array($dateString, $reviewDates);
                            $isSelected = $this->selectedDate === $dateString;
                        @endphp
                        <button wire:click="selectDate('{{ $dateString }}')" class="relative flex items-center justify-between p-3 w-full rounded-xl transition-all duration-200 text-xs font-medium border border-gray-100 dark:border-white/5 {{ $isSelected ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30' : 'hover:bg-gray-100 dark:hover:bg-white/10 text-gray-700 dark:text-gray-300' }}">
                            <span class="font-bold">{{ $weekItem['label'] }}</span>
                            <span class="{{ $isSelected ? 'text-indigo-100' : 'text-gray-400' }}">
                                {{ $weekItem['start_str'] }} تا {{ $weekItem['end_str'] }}
                            </span>
                            @if($hasReview)
                                <span class="absolute top-2 right-2 w-1.5 h-1.5 rounded-full {{ $isSelected ? 'bg-white' : 'bg-indigo-500' }}"></span>
                            @endif
                        </button>
                    @endforeach
                </div>
            
            @else
                <div class="flex items-center justify-between mb-4">
                    <span class="font-bold text-gray-800 dark:text-gray-200">ماه‌های سال جاری</span>
                    <span class="text-xs text-gray-500">{{ \Morilog\Jalali\Jalalian::now()->format('Y') }}</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    @foreach($calendarDays as $monthItem)
                        @php
                            $dateString = $monthItem['date']->toDateString();
                            $hasReview = in_array($dateString, $reviewDates);
                            $isSelected = $this->selectedDate === $dateString;
                        @endphp
                        <button wire:click="selectDate('{{ $dateString }}')" class="relative flex flex-col items-center justify-center h-14 w-full rounded-xl transition-all duration-200 text-xs font-medium border border-gray-100 dark:border-white/5 {{ $isSelected ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30 scale-105' : 'hover:bg-gray-100 dark:hover:bg-white/10 text-gray-700 dark:text-gray-300' }}">
                            <span class="font-bold">{{ $monthItem['label'] }}</span>
                            @if($hasReview)
                                <span class="absolute top-2 right-2 w-1.5 h-1.5 rounded-full {{ $isSelected ? 'bg-white' : 'bg-indigo-500' }}"></span>
                            @endif
                        </button>
                    @endforeach
                </div>
            @endif
            
            <div class="mt-4 pt-4 border-t border-gray-100 dark:border-white/5 flex items-center gap-2 text-xs text-gray-500">
                <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                تاریخ‌های دارای مرور
            </div>
        </div>

        <!-- ستون فرم -->
        <div class="lg:col-span-2">
            <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-3xl border border-white/60 dark:border-white/5 shadow-sm p-6 md:p-8">
                
                <div class="flex justify-between items-center mb-6 border-b border-gray-100 dark:border-white/5 pb-4">
                    <h3 class="font-bold text-gray-900 dark:text-white">
                        @if($currentReview) ویرایش مرور @else ثبت مرور جدید @endif
                        <span class="text-sm font-normal text-gray-500 mx-2">
                            @php
                                $displayDate = $this->selectedDate ? \Carbon\Carbon::parse($this->selectedDate) : now();
                            @endphp
                            {{ \Morilog\Jalali\Jalalian::fromCarbon($displayDate)->format('%d %B %Y') }}
                        </span>
                    </h3>
                </div>

                <div class="space-y-5">
                    @foreach($questions[$timeframe] as $index => $question)
                        <div x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                            <label class="block text-sm font-bold text-gray-800 dark:text-gray-200 mb-2">{{ $question }}</label>
                            <textarea wire:model="answers.{{ $index }}" rows="2" class="w-full bg-gray-50/50 dark:bg-black/20 border border-gray-200 dark:border-white/10 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none transition-all placeholder-gray-400"></textarea>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200/50 dark:border-white/10 flex justify-end">
                    <button wire:click="saveReview" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-2xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5">
                        ذخیره مرور
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>