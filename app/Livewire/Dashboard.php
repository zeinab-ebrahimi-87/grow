<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\HabitLog;
use Carbon\Carbon;
use Morilog\Jalali\Jalalian;

class Dashboard extends Component
{
    public $chartPeriod = 'weekly';
    public $chartKey = 0;

    public function setPeriod($period)
    {
        if (!in_array($period, ['daily', 'weekly', 'monthly'])) {
            return;
        }

        $this->chartPeriod = $period;
        $this->chartKey++;
    }

    public function render()
    {
        $user = auth()->user();
        $workspace = $user->workspaces()->first();

        if (!$workspace) {
            return view('livewire.dashboard', [
                'hasWorkspace' => false,
            ]);
        }

        $now = Carbon::now();
        $today = $now->copy()->startOfDay();

        // Goals
        $totalGoals = $workspace->goals()->count();

        $avgProgress = $totalGoals > 0
            ? round($workspace->goals()->avg('progress'))
            : 0;

        // Today's tasks
        $todayTasks = $workspace->tasks()
            ->where('timeframe', 'daily')
            ->whereDate('scheduled_date', $today->toDateString())
            ->get();

        $totalTasks = $todayTasks->count();

        $completedTasks = $todayTasks
            ->where('status', 'completed')
            ->count();

        // Habits
        $habits = $workspace->habits()->get();

        $totalHabits = $habits->count();
        $completedHabitsToday = 0;
        $maxStreak = 0;

        foreach ($habits as $habit) {
            $log = HabitLog::where('habit_id', $habit->id)
                ->where('user_id', $user->id)
                ->where('logged_date', $today->toDateString())
                ->first();

            if ($log && $log->amount >= $habit->target) {
                $completedHabitsToday++;
            }

            // Habit streak
            $streak = 0;
            $checkDate = $today->copy();

            if (!$log || $log->amount < $habit->target) {
                $checkDate->subDay();
            }

            while (true) {
                $hasCompleted = HabitLog::where('habit_id', $habit->id)
                    ->where('user_id', $user->id)
                    ->where('logged_date', $checkDate->toDateString())
                    ->where('amount', '>=', $habit->target)
                    ->exists();

                if (!$hasCompleted) {
                    break;
                }

                $streak++;
                $checkDate->subDay();
            }

            $maxStreak = max($maxStreak, $streak);
        }

        // Chart
        $chartLabels = [];
        $chartData = [];

        $jalaliNow = Jalalian::fromCarbon($now);
        $jalaliYear = $jalaliNow->getYear();
        $jalaliMonth = $jalaliNow->getMonth();

        if ($this->chartPeriod === 'daily') {

            // Last 7 days, including today
            for ($i = 6; $i >= 0; $i--) {
                $date = $today->copy()->subDays($i);

                $chartLabels[] = Jalalian::fromCarbon($date)
                    ->format('%A');

                $chartData[] = $this->getCompletionRate(
                    $workspace,
                    $user,
                    $date->copy()->startOfDay(),
                    $date->copy()->endOfDay()
                );
            }

        } elseif ($this->chartPeriod === 'weekly') {

            // Weeks of the current Jalali month
            $monthStart = (new Jalalian(
                $jalaliYear,
                $jalaliMonth,
                1
            ))->toCarbon()->startOfDay();

            $monthEnd = $jalaliNow
                ->getEndDayOfMonth()
                ->toCarbon()
                ->endOfDay();

            // Do not show future dates
            $monthEnd = $monthEnd->greaterThan($now)
                ? $now->copy()->endOfDay()
                : $monthEnd;

            $weekStart = Jalalian::fromCarbon($monthStart)
                ->getFirstDayOfWeek()
                ->toCarbon()
                ->startOfDay();

            $weekNumber = 1;

            while ($weekStart->lessThanOrEqualTo($monthEnd)) {

                $weekEnd = Jalalian::fromCarbon($weekStart)
                    ->getEndDayOfWeek()
                    ->toCarbon()
                    ->endOfDay();

                // Keep each week inside the current month
                $periodStart = $weekStart->lessThan($monthStart)
                    ? $monthStart->copy()
                    : $weekStart->copy();

                $periodEnd = $weekEnd->greaterThan($monthEnd)
                    ? $monthEnd->copy()
                    : $weekEnd->copy();

                $chartLabels[] = 'هفته ' . $weekNumber;

                $chartData[] = $this->getCompletionRate(
                    $workspace,
                    $user,
                    $periodStart,
                    $periodEnd
                );

                $weekStart = $weekStart->copy()->addWeek();
                $weekNumber++;
            }

        } else {

            // Months of the current Jalali year, from Farvardin to now
            for ($month = 1; $month <= $jalaliMonth; $month++) {

                $monthDate = new Jalalian(
                    $jalaliYear,
                    $month,
                    1
                );

                $monthStart = $monthDate
                    ->toCarbon()
                    ->startOfDay();

                $monthEnd = $monthDate
                    ->getEndDayOfMonth()
                    ->toCarbon()
                    ->endOfDay();

                // Do not include future dates in the current month
                if ($monthEnd->greaterThan($now)) {
                    $monthEnd = $now->copy()->endOfDay();
                }

                $chartLabels[] = $monthDate->format('%B');

                $chartData[] = $this->getCompletionRate(
                    $workspace,
                    $user,
                    $monthStart,
                    $monthEnd
                );
            }
        }

        $this->dispatch('update-chart', [
            'labels' => $chartLabels,
            'data' => $chartData,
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

    /**
     * Calculate combined completion percentage for:
     * 1. Tasks
     * 2. Checklist items
     * 3. Habits
     */
    private function getCompletionRate($workspace, $user, $start, $end)
    {
        $startDate = $start->toDateString();
        $endDate = $end->toDateString();

        /*
         * Tasks:
         * Include tasks scheduled in this period OR completed in this period.
         * This way, an older task completed today is counted today.
         */
        $tasks = $workspace->tasks()
            ->where(function ($query) use ($startDate, $endDate, $start, $end) {
                $query->whereBetween('scheduled_date', [
                    $startDate,
                    $endDate,
                ])->orWhereBetween('completed_at', [
                    $start,
                    $end,
                ]);
            })
            ->get();

        $totalTasks = $tasks->count();

        $completedTasks = $tasks
            ->where('status', 'completed')
            ->whereBetween('completed_at', [$start, $end])
            ->count();

        /*
         * Checklist items:
         * Include items created in this period OR completed in this period.
         * Checklist items are scoped through the current workspace.
         */
        $checklists = $workspace->checklists()
            ->with('items')
            ->get();

        $checklistItems = $checklists
            ->flatMap(function ($checklist) {
                return $checklist->items;
            })
            ->filter(function ($item) use ($start, $end, $startDate, $endDate) {
                $createdInPeriod = $item->created_at
                    && $item->created_at->between($start, $end);

                $completedInPeriod = $item->completed_at
                    && Carbon::parse($item->completed_at)->between($start, $end);

                return $createdInPeriod || $completedInPeriod;
            });

        $totalChecklistItems = $checklistItems->count();

        $completedChecklistItems = $checklistItems
            ->filter(function ($item) use ($start, $end) {
                return (bool) $item->is_completed
                    && $item->completed_at
                    && Carbon::parse($item->completed_at)->between($start, $end);
            })
            ->count();

        /*
         * Habits:
         * Every habit represents one expected completion per day.
         * A habit is completed when its log reaches its target.
         */
        $habits = $workspace->habits()->get();

        $totalHabits = $habits->count()
            * ($start->copy()->startOfDay()->diffInDays(
                $end->copy()->startOfDay()
            ) + 1);

        $completedHabits = 0;

        if ($habits->isNotEmpty()) {
            $habitIds = $habits->pluck('id');

            $logs = HabitLog::whereIn('habit_id', $habitIds)
                ->where('user_id', $user->id)
                ->whereBetween('logged_date', [$startDate, $endDate])
                ->get()
                ->keyBy(function ($log) {
                    return $log->habit_id . '_' . $log->logged_date;
                });

            foreach ($habits as $habit) {
                $date = $start->copy()->startOfDay();
                $lastDate = $end->copy()->startOfDay();

                while ($date->lessThanOrEqualTo($lastDate)) {
                    $key = $habit->id . '_' . $date->toDateString();
                    $log = $logs->get($key);

                    if ($log && $log->amount >= $habit->target) {
                        $completedHabits++;
                    }

                    $date->addDay();
                }
            }
        }

        // Combined percentage
        $totalItems = $totalTasks
            + $totalChecklistItems
            + $totalHabits;

        $completedItems = $completedTasks
            + $completedChecklistItems
            + $completedHabits;

        return $totalItems > 0
            ? (int) round(($completedItems / $totalItems) * 100)
            : 0;
    }
}
