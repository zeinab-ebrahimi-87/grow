<?php

namespace App\Livewire;

use App\Models\ChecklistItem;
use Livewire\Component;

class ChecklistManager extends Component
{
    public $timeframe = 'daily';
    public $newItemContent = '';

    private function workspace()
    {
        $workspace = auth()->user()->workspaces()->first();
        abort_unless($workspace, 404);

        return $workspace;
    }

    public function setTimeframe($tf)
    {
        validator(['timeframe' => $tf], [
            'timeframe' => 'required|in:daily,weekly,monthly',
        ])->validate();

        $this->timeframe = $tf;
        $this->reset('newItemContent');
    }

    public function addItem()
    {
        $this->validate([
            'timeframe' => 'required|in:daily,weekly,monthly',
            'newItemContent' => 'required|string|max:255',
        ]);

        $checklist = $this->workspace()->checklists()->firstOrCreate(
            ['timeframe' => $this->timeframe],
            ['title' => 'روتین ' . ($this->timeframe === 'daily' ? 'روزانه' : ($this->timeframe === 'weekly' ? 'هفتگی' : 'ماهانه'))]
        );

        $checklist->items()->create([
            'content' => $this->newItemContent,
            'is_completed' => false,
        ]);

        $this->newItemContent = '';
    }

    public function toggleItem($itemId)
    {
        $item = ChecklistItem::whereHas('checklist', function ($query) {
            $query->where('workspace_id', $this->workspace()->id);
        })->findOrFail($itemId);

        $item->update(['is_completed' => !$item->is_completed]);
    }

    public function deleteItem($itemId)
    {
        ChecklistItem::whereHas('checklist', function ($query) {
            $query->where('workspace_id', $this->workspace()->id);
        })->findOrFail($itemId)->delete();
    }

    public function render()
    {
        $workspace = auth()->user()->workspaces()->first();
        $checklist = $workspace
            ? $workspace->checklists()->where('timeframe', $this->timeframe)->first()
            : null;
        $items = $checklist ? $checklist->items()->latest()->get() : collect();

        return view('livewire.checklist-manager', [
            'items' => $items,
            'completedCount' => $items->where('is_completed', true)->count(),
            'totalCount' => $items->count(),
        ]);
    }
}
