<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Goal;
use App\Models\Task;
use App\Models\Habit;
use App\Models\HabitLog;
use Carbon\Carbon;

class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();
        $workspace = $user->workspaces()->first();

        if (!$workspace) {
            return view('livewire.dashboard', ['hasWorkspace' => false]);
        }

        // ۱. آمار اهداف
        $totalGoals = $workspace->goals()->count();
        $avgProgress = $totalGoals > 0 ? round($workspace->goals()->avg('progress')) : 0;

        // ۲. آمار وظایف امروز
        $todayTasks = $workspace->tasks()->where('timeframe', 'daily')->get();
        $totalTasks = $todayTasks->count();
        $completedTasks = $todayTasks->where('status', 'completed')->count();

        // ۳. آمار عادت‌ها
        $habits = $workspace->habits()->get();
        $totalHabits = $habits->count();
        $completedHabitsToday = 0;
        $maxStreak = 0;

        foreach ($habits as $habit) {
            $log = HabitLog::where('habit_id', $habit->id)
                ->where('user_id', $user->id)
                ->where('logged_date', now()->toDateString())
                ->first();
            
            if ($log && $log->amount >= $habit->target) {
                $completedHabitsToday++;
            }

            $streak = 0;
            $date = now()->startOfDay();
            $todayCompleted = HabitLog::where('habit_id', $habit->id)
                ->where('user_id', $user->id)
                ->whereDate('logged_date', $date->toDateString())
                ->where('amount', '>=', $habit->target)
                ->exists();
            if (!$todayCompleted) {
                $date->subDay();
            }

            while (true) {
                $completed = HabitLog::where('habit_id', $habit->id)
                    ->where('user_id', $user->id)
                    ->whereDate('logged_date', $date->toDateString())
                    ->where('amount', '>=', $habit->target)
                    ->exists();
                if (!$completed) {
                    break;
                }
                $streak++;
                $date->subDay();
            }
            if ($streak > $maxStreak) $maxStreak = $streak;
        }

        // ۴. محاسبه داده‌های نمودار برای ۷ روز اخیر
        $chartLabels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartLabels[] = \Morilog\Jalali\Jalalian::fromCarbon($date)->format('%A'); // نام روز هفته

            $dayTasks = $workspace->tasks()
                ->whereDate('created_at', $date->toDateString())
                ->get();
            
            $dayTotal = $dayTasks->count();
            $dayCompleted = $dayTasks->where('status', 'completed')->count();

            // اگر وظیفه‌ای نبود، ۰ ثبت کن
            $chartData[] = $dayTotal > 0 ? round(($dayCompleted / $dayTotal) * 100) : 0;
        }

        return view('livewire.dashboard', [
            'hasWorkspace' => true,
            'userName' => $user->name,
            'avgProgress' => $avgProgress,
            'completedTasks' => $completedTasks,
            'totalTasks' => $totalTasks,
            'completedHabitsToday' => $completedHabitsToday,
            'totalHabits' => $totalHabits,
            'maxStreak' => $maxStreak,
            'todayTasks' => $todayTasks->take(5),
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
        ]);
    }
}