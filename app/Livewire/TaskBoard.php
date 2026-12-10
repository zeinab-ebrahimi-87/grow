<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;

class TaskBoard extends Component
{
    public $timeframe;

    public $newTitles = [
        'morning' => '', 'noon' => '', 'night' => '',
        'sat' => '', 'sun' => '', 'mon' => '', 'tue' => '',
        'wed' => '', 'thu' => '', 'fri' => '',
        'week1' => '', 'week2' => '', 'week3' => '', 'week4' => '',
    ];

    private const SLOTS = [
        'daily' => ['morning', 'noon', 'night'],
        'weekly' => ['sat', 'sun', 'mon', 'tue', 'wed', 'thu', 'fri'],
        'monthly' => ['week1', 'week2', 'week3', 'week4'],
    ];

    private function tasks()
    {
        $workspace = auth()->user()->workspaces()->first();

        abort_unless($workspace, 404);

        return $workspace->tasks();
    }

    public function mount($timeframe)
    {
        validator(['timeframe' => $timeframe], [
            'timeframe' => 'required|in:daily,weekly,monthly',
        ])->validate();

        $this->timeframe = $timeframe;
    }

    public function addTask($slot)
    {
        validator(['slot' => $slot], [
            'slot' => 'required|in:' . implode(',', self::SLOTS[$this->timeframe] ?? []),
        ])->validate();

        $validated = validator(
            ['title' => $this->newTitles[$slot] ?? ''],
            ['title' => 'required|string|max:255']
        )->validate();

        $workspace = auth()->user()->workspaces()->first();

        abort_unless($workspace, 404);

        $workspace->tasks()->create([
            'title' => trim($validated['title']),
            'timeframe' => $this->timeframe,
            'slot' => $slot,
            'status' => 'planned',
            'priority' => 'medium',
            'scheduled_date' => now()->toDateString(),
            'completed_at' => null,
        ]);

        $this->newTitles[$slot] = '';

        session()->flash('success', 'برنامه جدید اضافه شد!');
    }

    public function toggleTask($taskId)
    {
        $workspace = auth()->user()->workspaces()->first();

        abort_unless($workspace, 404);

        $task = $workspace->tasks()->findOrFail($taskId);

        if ($task->status === 'completed') {

            // بازگرداندن وظیفه به حالت انجام‌نشده
            $task->status = 'planned';
            $task->completed_at = null;

        } else {

            // ثبت تاریخ و ساعت واقعی تکمیل وظیفه
            $task->status = 'completed';
            $task->completed_at = now();

        }

        $task->save();
    }

    public function deleteTask($taskId)
    {
        $this->tasks()->findOrFail($taskId)->delete();

        session()->flash('success', 'وظیفه حذف شد!');
    }

    public function render()
    {
        $workspace = auth()->user()->workspaces()->first();

        $allTasks = $workspace
            ? $workspace->tasks()
                ->where('timeframe', $this->timeframe)
                ->latest()
                ->get()
            : collect();

        $tasksBySlot = [];

        foreach (self::SLOTS[$this->timeframe] ?? [] as $slot) {
            $tasksBySlot[$slot] = $allTasks->where('slot', $slot);
        }

        return view('livewire.task-board', [
            'tasksBySlot' => $tasksBySlot
        ]);
    }
}
