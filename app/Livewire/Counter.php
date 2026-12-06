<?php
namespace App\Livewire;
use Livewire\Component;

class Counter extends Component
{
    public $count = 0;
    public function increment() { $this->count++; }
    public function render()
    {
        return <<<'HTML'
        <div class="p-10 text-center">
            <h1 class="text-2xl mb-4">تعداد: {{ $count }}</h1>
            <button wire:click="increment" class="bg-indigo-600 text-white px-6 py-2 rounded-xl">
                + یک عدد اضافه کن
            </button>
        </div>
        HTML;
    }
}