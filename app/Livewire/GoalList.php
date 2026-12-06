<?php

namespace App\Livewire;

use Livewire\Component;

class GoalList extends Component
{
    public $showModal = false;
    public $title = '';
    public $description = '';
    public $target_date = '';
    public $progress = 0;
    public $status = 'in_progress';
    public $editMode = false;
    public $goalId;

    private function goals()
    {
        $workspace = auth()->user()->workspaces()->first();
        abort_unless($workspace, 404);

        return $workspace->goals();
    }

    public function openModal()
    {
        $this->editMode = false;
        $this->reset(['title', 'description', 'target_date', 'goalId']);
        $this->progress = 0;
        $this->status = 'in_progress';
        $this->showModal = true;
        $this->resetValidation();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->editMode = false;
        $this->reset(['title', 'description', 'target_date', 'goalId']);
        $this->progress = 0;
        $this->status = 'in_progress';
        $this->resetValidation();
    }

    public function editGoal($id)
    {
        $goal = $this->goals()->findOrFail($id);
        $this->editMode = true;
        $this->goalId = $goal->id;
        $this->title = $goal->title;
        $this->description = $goal->description;
        $this->target_date = $goal->target_date;
        $this->progress = $goal->progress;
        $this->status = $goal->status;
        $this->showModal = true;
        $this->resetValidation();
    }

    public function deleteGoal($id)
    {
        $this->goals()->findOrFail($id)->delete();
        session()->flash('success', 'هدف حذف شد!');
    }

    public function updateProgress($id, $value)
    {
        $validated = validator(['progress' => $value], [
            'progress' => 'required|integer|min:0|max:100',
        ])->validate();

        $goal = $this->goals()->findOrFail($id);
        $goal->progress = $validated['progress'];
        if ($goal->progress === 100) {
            $goal->status = 'completed';
        } elseif ($goal->status === 'completed') {
            $goal->status = 'in_progress';
        }
        $goal->save();
    }

    public function updateStatus($id, $status)
    {
        validator(['status' => $status], [
            'status' => 'required|in:in_progress,completed,postponed',
        ])->validate();

        $goal = $this->goals()->findOrFail($id);
        $goal->status = $status;
        if ($status === 'completed') {
            $goal->progress = 100;
        }
        $goal->save();
    }

    public function saveGoal()
    {
        $validated = $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_date' => 'nullable|string|max:50',
            'progress' => 'required|integer|min:0|max:100',
            'status' => 'required|string|in:in_progress,completed,postponed',
        ]);

        $attributes = $validated;
        if ($attributes['status'] === 'completed') {
            $attributes['progress'] = 100;
        }

        if ($this->editMode) {
            $this->goals()->findOrFail($this->goalId)->update($attributes);
            session()->flash('success', 'هدف با موفقیت ویرایش شد!');
        } else {
            $workspace = auth()->user()->workspaces()->first();
            abort_unless($workspace, 404);
            $workspace->goals()->create($attributes);
            \App\Services\AchievementService::check(auth()->user(), 'first_goal');
            session()->flash('success', 'هدف جدید با موفقیت ذخیره شد!');
        }

        $this->closeModal();
    }

    public function render()
    {
        $workspace = auth()->user()->workspaces()->first();
        $goals = $workspace ? $workspace->goals()->latest()->get() : collect();

        return view('livewire.goal-list', ['goals' => $goals]);
    }
}
