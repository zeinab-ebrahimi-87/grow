<?php
namespace App\Livewire;
use Livewire\Component;
use App\Models\Achievement;

class AchievementList extends Component
{
    public function render()
    {
        $allAchievements = Achievement::all();
        $userAchievements = auth()->user()->achievements->pluck('id')->toArray();
        $totalPoints = auth()->user()->achievements->sum('points');

        return view('livewire.achievement-list', [
            'achievements' => $allAchievements,
            'unlockedIds' => $userAchievements,
            'totalPoints' => $totalPoints
        ]);
    }
}