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
            ->where('timeframe', $this->timeframe)
            ->whereDate('review_date', $this->selectedDate)
            ->first();

        if ($existing) {
            $existing->update(['answers' => $this->answers]);
            session()->flash('success', 'مرور شما با موفقیت ویرایش شد!');
        } else {
            $workspace->reviews()->create([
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
        
        if ($this->timeframe === 'daily') {
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();
            for ($date = $start; $date->lte($end); $date->addDay()) {
                $calendarDays[] = $date->copy();
            }
        } elseif ($this->timeframe === 'weekly') {
            // ۴ هفته ساده و استاندارد
            for ($i = 1; $i <= 4; $i++) {
                $weekStart = Carbon::now()->startOfMonth()->addWeeks($i - 1);
                $calendarDays[] = [
                    'label' => "هفته $i",
                    'date' => $weekStart,
                    'start_str' => Jalalian::fromCarbon($weekStart)->format('d %b'),
                    'end_str' => Jalalian::fromCarbon($weekStart->copy()->addDays(6))->format('d %b'),
                ];
            }
        } else {
            // ۱۲ ماه سال
            $startOfYear = Carbon::now()->startOfYear();
            for ($i = 0; $i < 12; $i++) {
                $monthStart = $startOfYear->copy()->addMonths($i);
                $calendarDays[] = [
                    'label' => Jalalian::fromCarbon($monthStart)->format('%B'),
                    'date' => $monthStart,
                ];
            }
        }

        $reviewDates = $workspace ? $workspace->reviews()
            ->where('timeframe', $this->timeframe)
            ->pluck('review_date')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray() : [];

        $currentReview = $workspace ? $workspace->reviews()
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