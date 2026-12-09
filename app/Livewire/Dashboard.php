<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\HabitLog;
use Carbon\Carbon;

class Dashboard extends Component
{
    public $chartPeriod = 'weekly'; 
    public $chartKey = 0;

    public function setPeriod($period)
    {
        $this->chartPeriod = $period;
        $this->chartKey++;
    }

    public function render()
    {
        $user = auth()->user();
        $workspace = $user->workspaces()->first();

        if (!$workspace) {
            return view('livewire.dashboard', ['hasWorkspace' => false]);
        }

        // آمار اهداف
        $totalGoals = $workspace->goals()->count();
        $avgProgress = $totalGoals > 0 ? round($workspace->goals()->avg('progress')) : 0;

        // آمار وظایف امروز (بر اساس تاریخ ایجاد)
        $todayTasks = $workspace->tasks()
            ->where('timeframe', 'daily')
            ->whereDate('created_at', now()->toDateString())
            ->get();
            
        $totalTasks = $todayTasks->count();
        $completedTasks = $todayTasks->where('status', 'completed')->count();

        // آمار عادت‌ها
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
            $checkDate = now();
            
            $todayLog = HabitLog::where('habit_id', $habit->id)
                ->where('user_id', $user->id)
                ->where('logged_date', $checkDate->toDateString())
                ->where('amount', '>', 0)->exists();
                
            if (!$todayLog) $checkDate->subDay();

            while (true) {
                $hasLog = HabitLog::where('habit_id', $habit->id)
                    ->where('user_id', $user->id)
                    ->where('logged_date', $checkDate->toDateString())
                    ->where('amount', '>', 0)->exists();
                    
                if ($hasLog) {
                    $streak++;
                    $checkDate->subDay();
                } else {
                    break;
                }
            }
            if ($streak > $maxStreak) $maxStreak = $streak;
        }

        $chartLabels = [];
        $chartData = [];

        if ($this->chartPeriod === 'daily') {
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $chartLabels[] = \Morilog\Jalali\Jalalian::fromCarbon($date)->format('%A');
                $chartData[] = $this->getCompletionRate($workspace, $date);
            }
        } elseif ($this->chartPeriod === 'weekly') {
            for ($i = 3; $i >= 0; $i--) {
                $start = Carbon::now()->subWeeks($i)->startOfWeek();
                $end = Carbon::now()->subWeeks($i)->endOfWeek();
                $chartLabels[] = 'هفته ' . (4 - $i);
                
                $weekTasks = $workspace->tasks()
                    ->whereBetween('updated_at', [$start, $end])
                    ->get();
                    
                $total = $weekTasks->count();
                $completed = $weekTasks->where('status', 'completed')->count();
                $chartData[] = $total > 0 ? round(($completed / $total) * 100) : 0;
            }
        } else {
            for ($i = 5; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);
                $chartLabels[] = \Morilog\Jalali\Jalalian::fromCarbon($date)->format('%B');
                
                $monthTasks = $workspace->tasks()
                    ->whereMonth('updated_at', $date->month)
                    ->get();
                    
                $total = $monthTasks->count();
                $completed = $monthTasks->where('status', 'completed')->count();
                $chartData[] = $total > 0 ? round(($completed / $total) * 100) : 0;
            }
        }

        $this->dispatch('update-chart', [
            'labels' => $chartLabels,
            'data' => $chartData
        ]);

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
            'chartKey' => $this->chartKey,
        ]);
    }

    private function getCompletionRate($workspace, $date)
    {
        $dayTasks = $workspace->tasks()
            ->whereDate('updated_at', $date->toDateString())
            ->get();
            
        $total = $dayTasks->count();
        $completed = $dayTasks->where('status', 'completed')->count();
        
        return $total > 0 ? round(($completed / $total) * 100) : 0;
    }
}