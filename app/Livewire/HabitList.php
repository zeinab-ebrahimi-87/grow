<?php

namespace App\Livewire;

use App\Models\Habit;
use App\Models\HabitLog;
use Carbon\Carbon;
use Livewire\Component;

class HabitList extends Component
{
    public $showModal = false;
    public $name = '';
    public $target = 1;
    public $unit = 'بار';
    public $icon = 'water';
    public $editMode = false;
    public $habitId;

    private function habits()
    {
        $workspace = auth()->user()->workspaces()->first();
        abort_unless($workspace, 404);

        return $workspace->habits();
    }

    public function openModal()
    {
        $this->editMode = false;
        $this->reset(['name', 'target', 'unit', 'icon', 'habitId']);
        $this->target = 1;
        $this->unit = 'بار';
        $this->icon = 'water';
        $this->showModal = true;
        $this->resetValidation();
    }

    public function editHabit($id)
    {
        $habit = $this->habits()->findOrFail($id);
        $this->editMode = true;
        $this->habitId = $habit->id;
        $this->name = $habit->name;
        $this->target = $habit->target;
        $this->unit = $habit->unit;
        $this->icon = $habit->icon;
        $this->showModal = true;
    }

    public function deleteHabit($id)
    {
        $this->habits()->findOrFail($id)->delete();
        session()->flash('success', 'عادت حذف شد!');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->editMode = false;
        $this->reset(['name', 'target', 'unit', 'icon', 'habitId']);
        $this->resetValidation();
    }

    public function saveHabit()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'target' => 'required|integer|min:1|max:100000',
            'unit' => 'required|string|max:50',
            'icon' => 'required|string|max:100',
        ]);

        if ($this->editMode) {
            $this->habits()->findOrFail($this->habitId)->update($validated);
            session()->flash('success', 'عادت با موفقیت ویرایش شد!');
        } else {
            $workspace = auth()->user()->workspaces()->first();
            abort_unless($workspace, 404);
            $workspace->habits()->create($validated);
            \App\Services\AchievementService::check(auth()->user(), 'first_habit');
            session()->flash('success', 'عادت جدید ساخته شد!');
        }

        $this->closeModal();
    }

    public function logHabit($habitId)
    {
        $habit = $this->habits()->findOrFail($habitId);
        $today = now()->toDateString();
        $log = $habit->logs()
            ->where('user_id', auth()->id())
            ->where('logged_date', $today)
            ->first();

        if ($log) {
            $log->update(['amount' => $log->amount >= $habit->target ? 0 : $log->amount + 1]);
        } else {
            HabitLog::create([
                'habit_id' => $habit->id,
                'user_id' => auth()->id(),
                'logged_date' => $today,
                'amount' => 1,
            ]);
        }

        $streak = 0;
        $date = now()->startOfDay();
        while (true) {
            $completed = $habit->logs()
                ->where('user_id', auth()->id())
                ->whereDate('logged_date', $date->toDateString())
                ->where('amount', '>=', $habit->target)
                ->exists();
            if (!$completed) {
                break;
            }
            $streak++;
            $date->subDay();
        }

        if ($streak >= 7) {
            \App\Services\AchievementService::check(auth()->user(), 'streak_7');
        }
    }

    public function render()
    {
        $workspace = auth()->user()->workspaces()->first();
        $habits = $workspace ? $workspace->habits()->with(['logs' => function ($query) {
            $query->where('user_id', auth()->id())
                ->orderBy('logged_date');
        }])->get() : collect();

        $today = now()->toDateString();

        foreach ($habits as $habit) {
            $logs = $habit->logs->keyBy(fn ($log) => Carbon::parse($log->logged_date)->toDateString());
            $todayLog = $logs->get($today);
            $habit->today_amount = $todayLog?->amount ?? 0;
            $habit->progress_percent = min(100, $habit->target > 0 ? ($habit->today_amount / $habit->target) * 100 : 0);

            // استمرار فقط با تکمیل هدف روزانه محاسبه می‌شود؛ اگر امروز انجام نشده، از دیروز ادامه می‌دهیم.
            $date = now()->startOfDay();
            if (($logs->get($date->toDateString())?->amount ?? 0) < $habit->target) {
                $date->subDay();
            }

            $streak = 0;
            while (($logs->get($date->toDateString())?->amount ?? 0) >= $habit->target) {
                $streak++;
                $date->subDay();
            }
            $habit->streak = $streak;
        }

        return view('livewire.habit-list', ['habits' => $habits]);
    }
}
