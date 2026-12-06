@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto h-[calc(100vh-6rem)] flex flex-col">
        <div class="mb-6 flex justify-between items-center shrink-0">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">برنامه‌ریزی</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">مدیریت و چیدمان کارها در بازه‌های زمانی مختلف.</p>
            </div>
        </div>

        <!-- فراخوانی Livewire -->
        <livewire:task-board :timeframe="request()->query('timeframe', 'daily')" />
    </div>
@endsection