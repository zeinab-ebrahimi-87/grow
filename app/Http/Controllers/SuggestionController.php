<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HabitLog;
use Carbon\Carbon;

class SuggestionController extends Controller
{
    public function index()
    {
        $workspace = auth()->user()->workspaces()->first();
        
        if (!$workspace) {
            return view('suggestions.index', ['suggestions' => ['لطفاً ابتدا یک فضای کاری بسازید.']]);
        }

        $suggestions = [];
        $userId = auth()->id();

        // ۱. تحلیل اهداف (کمترین پیشرفت یا در حال انجام)
        $lowestProgressGoal = $workspace->goals()
            ->where('status', 'in_progress')
            ->orderBy('progress', 'asc')
            ->first();

        if ($lowestProgressGoal) {
            $suggestions[] = "**🎯 هدف کم‌پیشرفت:** هدف «{$lowestProgressGoal->title}» فقط {$lowestProgressGoal->progress}٪ پیشرفت داشته است. یک قدم کوچک (مثلاً ۱۵ دقیقه) برای این هدف بردارید تا از رکود خارج شود.";
        } else {
            $goals = $workspace->goals()->latest()->take(1)->get();
            if ($goals->isNotEmpty()) {
                $suggestions[] = "**🚀 هدف فعال:** شما هدف «{$goals->first()->title}» را در دست دارید. امروز یک قدم کوچک برای آن بردارید.";
            }
        }

        // ۲. تحلیل عادت‌ها
        $habits = $workspace->habits()->get();
        $atRiskHabit = null;
        $maxStreakAtRisk = 0;

        foreach ($habits as $habit) {
            $todayLog = HabitLog::where('habit_id', $habit->id)
                ->where('user_id', $userId)
                ->where('logged_date', now()->toDateString())
                ->first();
            
            if (!$todayLog || $todayLog->amount < $habit->target) {
                $streak = 0;
                $date = now()->subDay();
                while (true) {
                    $hasLog = HabitLog::where('habit_id', $habit->id)
                        ->where('user_id', $userId)
                        ->where('logged_date', $date->toDateString())
                        ->where('amount', '>', 0)->exists();
                    if ($hasLog) {
                        $streak++;
                        $date->subDay();
                    } else break;
                }
                
                if ($streak > $maxStreakAtRisk) {
                    $maxStreakAtRisk = $streak;
                    $atRiskHabit = $habit;
                }
            }
        }

        if ($atRiskHabit && $maxStreakAtRisk > 0) {
            $log = HabitLog::where('habit_id', $atRiskHabit->id)->where('user_id', $userId)->where('logged_date', now()->toDateString())->first();
            $remaining = $atRiskHabit->target - (optional($log)->amount ?? 0);
            $suggestions[] = "**🔥 خطر قطع زنجیره:** عادت «{$atRiskHabit->name}» یک زنجیره {$maxStreakAtRisk} روزه دارد. فقط {$remaining} {$atRiskHabit->unit} تا هدف مونده!";
        } elseif ($habits->isNotEmpty()) {
            $randomHabit = $habits->random();
            $suggestions[] = "**✅ عادت‌ها در مسیر:** همه عادت‌هایت را خوب پیش می‌بری. عادت «{$randomHabit->name}» را امشب انجام بده.";
        }

        // ۳. تحلیل وظایف
        $overdueTasks = $workspace->tasks()
            ->where('status', '!=', 'completed')
            ->whereDate('created_at', '<', now()->toDateString())
            ->take(2)
            ->get();

        if ($overdueTasks->count() > 0) {
            $taskNames = $overdueTasks->pluck('title')->implode('» و «');
            $suggestions[] = "**📋 تسک‌های عقب‌افتاده:** تسک‌های «{$taskNames}» مانده‌اند. یکی از آن‌ها را با تکنیک Pomodoro انجام دهید.";
        } else {
            $pendingTask = $workspace->tasks()->where('status', 'pending')->latest()->first();
            if ($pendingTask) {
                $suggestions[] = "**🚀 آماده شروع:** تسک «{$pendingTask->title}» در برنامه دارید. ۵ دقیقه برای شروعش وقت بگذارید.";
            }
        }

        // ۴. پیشنهاد عمومی
        if (count($suggestions) < 3) {
            $suggestions[] = "**📝 مرور روزانه:** قبل از خواب، ۵ دقیقه به کارهای امروزت فکر کن.";
        }

        $suggestions = array_slice($suggestions, 0, 3);

        return view('suggestions.index', compact('suggestions'));
    }
}