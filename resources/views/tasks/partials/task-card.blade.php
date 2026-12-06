<div class="bg-white dark:bg-gray-800 p-4 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow group">
    <div class="flex justify-between items-start mb-2">
        <h3 class="font-medium text-gray-900 dark:text-white text-sm">{{ $task->title }}</h3>
        <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
            <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
        </button>
    </div>
    
    <div class="flex items-center justify-between mt-4">
        <!-- برچسب اولویت -->
        @if($task->priority === 'high')
            <span class="px-2 py-1 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-[10px] rounded font-medium">اولویت بالا</span>
        @elseif($task->priority === 'medium')
            <span class="px-2 py-1 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 text-[10px] rounded font-medium">اولویت متوسط</span>
        @else
            <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-[10px] rounded font-medium">اولویت پایین</span>
        @endif

        <!-- تاریخ -->
        @if($task->due_date)
            <span class="text-[11px] text-gray-500 flex items-center gap-1">
                <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                {{ $task->due_date }}
            </span>
        @endif
    </div>
</div>