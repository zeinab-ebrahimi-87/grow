<?php

namespace App\Livewire;

use Livewire\Component;

class SuggestionList extends Component
{
    public $showModal = false;
    public $title = '';
    public $description = '';
    public $timeframe = 'daily';

    private function suggestions()
    {
        $workspace = auth()->user()->workspaces()->first();
        abort_unless($workspace, 404);

        return $workspace->suggestions();
    }

    public function openModal()
    {
        $this->reset(['title', 'description', 'timeframe']);
        $this->timeframe = 'daily';
        $this->showModal = true;
        $this->resetValidation();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['title', 'description', 'timeframe']);
        $this->timeframe = 'daily';
        $this->resetValidation();
    }

    public function saveSuggestion()
    {
        $validated = $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'timeframe' => 'required|in:daily,weekly,monthly',
        ]);

        $workspace = auth()->user()->workspaces()->first();
        abort_unless($workspace, 404);
        $workspace->suggestions()->create($validated);

        $this->closeModal();
        session()->flash('success', 'پیشنهاد جدید ساخته شد!');
    }

    public function deleteSuggestion($id)
    {
        $this->suggestions()->findOrFail($id)->delete();
        session()->flash('success', 'پیشنهاد حذف شد!');
    }

    public function render()
    {
        $workspace = auth()->user()->workspaces()->first();
        $goals = $workspace ? $workspace->goals()->latest()->take(3)->get() : collect();
        $suggestions = $workspace ? $workspace->suggestions()->latest()->get() : collect();

        return view('livewire.suggestion-list', compact('goals', 'suggestions'));
    }
}
