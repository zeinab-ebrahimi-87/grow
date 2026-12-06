<?php
namespace App\Services;

use App\Models\Achievement;
use App\Models\User;

class AchievementService
{
    public static function check(User $user, $key)
    {
        $achievement = Achievement::where('key', $key)->first();
        
        if (!$achievement) return;

        // اگر کاربر قبلاً این مدال رو نگرفته باشه
        if (!$user->achievements()->where('achievement_id', $achievement->id)->exists()) {
            $user->achievements()->attach($achievement->id, ['unlocked_at' => now()]);
        }
    }
}