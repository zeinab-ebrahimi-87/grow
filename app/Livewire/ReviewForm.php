<?php

namespace App\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use Morilog\Jalali\Jalalian;

class ReviewForm extends Component
{
    public $timeframe = 'daily';
    public $answers = []; 
    public $selectedDate = null;

    public $questions = [
        'daily' => [
            'امروز چه کاری رو تمام کردی؟',
            'چه چیزی انرژی‌ات را گرفت؟',
            'فردا مهم‌ترین خروجی چیست؟',
            'چه کارهایی رو باید به فردا منتقل کنی؟',
        ],
        'weekly' => [
            'چه روزهایی برنامه کامل اجرا شد؟',
            'خروجی فنی هفته چیست؟',
            'میانگین خواب و سطح انرژی چه بود؟',
            'چند روز ورزش کردی؟',
            'چقدر خرج کردی؟',
            'چه کار فوری‌ای برنامه را منحل کرد؟',
            'سه اولویت هفته بعد چیست؟',
        ],
        'monthly' => [
            'کدام خروجی‌ها واقعا تکمیل شدند؟',
            'چند ساعت مفید کار کردم برای هر بخش؟',
            'کدام عادت‌ها پایدار ماندند؟',
            'آیا هزینه‌ها زیر سقف بودجه بودند؟',
            'کدام فعالیت نتیجه کم ولی زمان زیادی مصرف کرد؟',
            'برای ماه بعد کدام هدف حذف، کوچک‌تر یا بزرگ‌تر شود؟',
        ],
    ];

    public function mount()
    {
        $this->selectedDate = now()->toDateString();
    }

    public function setTimeframe($tf)
    {
        validator(['timeframe' => $tf], ['timeframe' => 'required|in:daily,weekly,monthly'])->validate();
        $this->timeframe = $tf;
        $this->answers = [];
        $this->selectedDate = now()->toDateString();
    }

    public function selectDate($date)
    {
        validator([
            'date' => $date,
            'timeframe' => $this->timeframe,
        ], [
            'date' => 'required|date_format:Y-m-d',
            'timeframe' => 'required|in:daily,weekly,monthly',
        ])->validate();
        
        $this->selectedDate = $date;
        $this->answers = [];
        
        $workspace = auth()->user()->workspaces()->first();
        abort_unless($workspace, 404);
        
        $existingReview = $workspace->reviews()
            ->where('user_id', auth()->id())
            ->where('timeframe', $this->timeframe)
            ->whereDate('review_date', $date)
            ->first();
            
        if ($existingReview) {
            $this->answers = $existingReview->answers ?? [];
        }
    }

    public function saveReview()
    {
        $this->validate([
            'timeframe' => 'required|in:daily,weekly,monthly',
            'selectedDate' => 'required|date_format:Y-m-d',
            'answers' => 'array',
            'answers.*' => 'nullable|string|max:5000',
        ]);

        $workspace = auth()->user()->workspaces()->first();
        abort_unless($workspace, 404);

        $existing = $workspace->reviews()
            ->where('user_id', auth()->id())
            ->where('timeframe', $this->timeframe)
            ->whereDate('review_date', $this->selectedDate)
            ->first();

        if ($existing) {
            $existing->update(['answers' => $this->answers]);
            session()->flash('success', 'مرور شما با موفقیت ویرایش شد!');
        } else {
            $workspace->reviews()->create([
                'user_id' => auth()->id(),
                'timeframe' => $this->timeframe,
                'review_date' => Carbon::parse($this->selectedDate)->toDateString(),
                'answers' => $this->answers,
            ]);
            \App\Services\AchievementService::check(auth()->user(), 'first_review');
            session()->flash('success', 'مرور شما با موفقیت ثبت شد!');
        }

        $this->answers = [];
    }

        public function render()
    {
        $workspace = auth()->user()->workspaces()->first();
        
        $calendarDays = [];
        $nowJalali = \Morilog\Jalali\Jalalian::now();
        $currentYear = $nowJalali->getYear();
        $currentMonth = $nowJalali->getMonth();

        if ($this->timeframe === 'daily') {
            if ($currentMonth <= 6) {
                $daysInMonth = 31; 
            } elseif ($currentMonth <= 11) {
                $daysInMonth = 30; 
            } else {
                $isLeap = (new \Morilog\Jalali\Jalalian($currentYear, 12, 1))->isLeapYear();
                $daysInMonth = $isLeap ? 30 : 29;
            }

            for ($i = 1; $i <= $daysInMonth; $i++) {
                $jalaliDate = new \Morilog\Jalali\Jalalian($currentYear, $currentMonth, $i);
                $calendarDays[] = $jalaliDate->toCarbon();
            }
        
        } elseif ($this->timeframe === 'weekly') {
            if ($currentMonth <= 6) {
                $daysInMonth = 31;
            } elseif ($currentMonth <= 11) {
                $daysInMonth = 30;
            } else {
                $isLeap = (new \Morilog\Jalali\Jalalian($currentYear, 12, 1))->isLeapYear();
                $daysInMonth = $isLeap ? 30 : 29;
            }

            $startOfMonth = (new \Morilog\Jalali\Jalalian($currentYear, $currentMonth, 1))->toCarbon();
            $endOfMonth = $startOfMonth->copy()->addDays($daysInMonth - 1);

            $weekStart = $startOfMonth->copy();
            $weekCount = 1;

            while ($weekStart->lte($endOfMonth)) {
                $weekEnd = $weekStart->copy()->addDays(6);
                
                if ($weekEnd->gt($endOfMonth)) {
                    $weekEnd = $endOfMonth->copy();
                }

                $calendarDays[] = [
                    'label' => "هفته " . $weekCount,
                    'date' => $weekStart->copy(),
                    'start_str' => \Morilog\Jalali\Jalalian::fromCarbon($weekStart)->format('d %b'),
                    'end_str' => \Morilog\Jalali\Jalalian::fromCarbon($weekEnd)->format('d %b'),
                ];

                $weekStart->addDays(7);
                $weekCount++;
            }
        
        } else {
            // ۱۲ ماه از سال شمسی جاری (فروردین تا اسفند)
            for ($i = 1; $i <= 12; $i++) {
                $monthStart = (new \Morilog\Jalali\Jalalian($currentYear, $i, 1))->toCarbon();
                $calendarDays[] = [
                    'label' => \Morilog\Jalali\Jalalian::fromCarbon($monthStart)->format('%B'),
                    'date' => $monthStart,
                ];
            }
        }

        $reviewDates = $workspace ? $workspace->reviews()
            ->where('user_id', auth()->id())
            ->where('timeframe', $this->timeframe)
            ->pluck('review_date')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray() : [];

        $currentReview = $workspace ? $workspace->reviews()
            ->where('user_id', auth()->id())
            ->where('timeframe', $this->timeframe)
            ->whereDate('review_date', $this->selectedDate)
            ->first() : null;

        return view('livewire.review-form', [
            'calendarDays' => $calendarDays,
            'reviewDates' => $reviewDates,
            'currentReview' => $currentReview,
        ]);
    }
}