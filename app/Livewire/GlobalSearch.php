<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Goal;
use App\Models\Task;
use App\Models\Habit;

class GlobalSearch extends Component
{
    public $query = '';
    public $results = [];

    public function updatedQuery()
    {
        // اگر تایپ شده کمتر از ۲ کاراکتر بود، جستجو نکن
        if (strlen($this->query) < 2) {
            $this->results = [];
            return;
        }

        $workspace = auth()->user()->workspaces()->first();
        if (!$workspace) return;

        $searchTerm = '%' . $this->query . '%';

        // جستجو در اهداف
        $goals = $workspace->goals()
            ->where('title', 'like', $searchTerm)
            ->take(3)
            ->get()
            ->map(fn($item) => [
                'type' => 'هدف',
                'title' => $item->title,
                'url' => route('goals.index'),
                'icon' => 'flag',
            ]);

        // جستجو در وظایف
        $tasks = $workspace->tasks()
            ->where('title', 'like', $searchTerm)
            ->take(3)
            ->get()
            ->map(fn($item) => [
                'type' => 'برنامه',
                'title' => $item->title,
                'url' => route('tasks.index', ['timeframe' => $item->timeframe]),
                'icon' => 'calendar',
            ]);

        // جستجو در عادت‌ها
        $habits = $workspace->habits()
            ->where('name', 'like', $searchTerm)
            ->take(3)
            ->get()
            ->map(fn($item) => [
                'type' => 'عادت',
                'title' => $item->name,
                'url' => route('habits.index'),
                'icon' => 'heart',
            ]);

        // ترکیب نتایج
        $this->results = $goals->concat($tasks)->concat($habits)->toArray();
    }

    public function clearSearch()
    {
        $this->query = '';
        $this->results = [];
    }

    public function render()
    {
        return view('livewire.global-search');
    }
}