<div class="bg-gray-50 dark:bg-gray-900/50 p-3 rounded-lg border border-gray-100 dark:border-gray-700 flex items-start gap-3 group hover:border-indigo-300 dark:hover:border-indigo-700 transition-colors">
    <input type="checkbox" class="mt-1 w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 shrink-0">
    <div class="flex-1 min-w-0">
        <p class="text-sm text-gray-800 dark:text-gray-200 font-medium truncate">{{ $task->title }}</p>
        <div class="flex items-center gap-2 mt-1.5">
            @if($task->due_date)
                <span class="text-[10px] text-gray-500 bg-white dark:bg-gray-800 px-1.5 py-0.5 rounded border border-gray-200 dark:border-gray-700">
                    {{ $task->due_date }}
                </span>
            @endif
            @if($task->priority === 'high')
                <span class="text-[10px] text-red-600 dark:text-red-400">● مهم</span>
            @endif
        </div>
    </div>
</div>