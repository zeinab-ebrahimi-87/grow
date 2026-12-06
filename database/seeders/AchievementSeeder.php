<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Achievement;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            ['key' => 'first_goal', 'title' => 'شروع طوفانی', 'description' => 'اولین هدف خود را ساختی!', 'icon' => 'flag', 'color' => 'indigo', 'points' => 10],
            ['key' => 'first_habit', 'title' => 'قدم اول', 'description' => 'اولین عادت خود را ثبت کردی.', 'icon' => 'sparkles', 'color' => 'green', 'points' => 10],
            ['key' => 'streak_7', 'title' => 'هفت روز استمرار', 'description' => 'یک هفته کامل به عادتت پایبند موندی.', 'icon' => 'fire', 'color' => 'orange', 'points' => 50],
            ['key' => 'first_review', 'title' => 'تفکر و بازبینی', 'description' => 'اولین مرور روزانه خود را ثبت کردی.', 'icon' => 'eye', 'color' => 'purple', 'points' => 20],
        ];

        foreach ($achievements as $ach) {
            Achievement::updateOrCreate(['key' => $ach['key']], $ach);
        }
    }
}