<div>
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.500ms class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-3 rounded-xl mb-4 text-sm flex justify-between items-center">
            {{ session('success') }}
            <button @click="show = false" class="text-green-700 hover:text-green-900"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
    @endif

    <!-- تب‌ها -->
    <div class="flex gap-2 mb-6 bg-white/50 dark:bg-white/5 p-1.5 rounded-2xl w-fit border border-white/50 dark:border-white/10 backdrop-blur-md shadow-sm shrink-0">
        <button wire:click="$set('timeframe', 'daily')" class="px-6 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $timeframe === 'daily' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-white/30' }}">برنامه روزانه</button>
        <button wire:click="$set('timeframe', 'weekly')" class="px-6 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $timeframe === 'weekly' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-white/30' }}">برنامه هفتگی</button>
        <button wire:click="$set('timeframe', 'monthly')" class="px-6 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $timeframe === 'monthly' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-white/30' }}">برنامه ماهانه</button>
    </div>

    <div class="flex-1 overflow-y-auto pb-10" wire:key="tf-{{ $timeframe }}">
        
        <!-- حالت روزانه -->
        @if($timeframe === 'daily')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 h-full min-h-[400px] animate-fade-in">
                <!-- صبح -->
                <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-3xl border border-white/60 dark:border-white/5 shadow-sm flex flex-col overflow-hidden">
                    <div class="p-4 bg-yellow-50/50 dark:bg-yellow-900/10 border-b border-white/40 dark:border-white/5">
                        <h3 class="font-bold text-yellow-700 dark:text-yellow-500">صبح</h3>
                    </div>
                    <div class="p-4 flex-1 space-y-3">
                        @foreach($tasksBySlot['morning'] ?? [] as $task)
                            <div class="group bg-white dark:bg-gray-800 p-3 rounded-xl border border-gray-100 dark:border-white/5 shadow-sm flex items-center justify-between gap-2 transition-all hover:shadow-md">
                                <div class="flex items-center gap-2 flex-1 min-w-0">
                                    <input type="checkbox" wire:click="toggleTask({{ $task->id }})" {{ $task->status === 'completed' ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 cursor-pointer shrink-0">
                                    <p class="text-sm font-medium truncate {{ $task->status === 'completed' ? 'text-gray-400 line-through' : 'text-gray-800 dark:text-gray-200' }}">{{ $task->title }}</p>
                                </div>
                                <button wire:click="deleteTask({{ $task->id }})" class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-red-500 transition-all p-1 shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <form wire:submit.prevent="addTask('morning')" class="p-3 border-t border-gray-100/50 dark:border-white/5 bg-gray-50/50 dark:bg-black/10">
                        <input type="text" wire:model="newTitles.morning" placeholder="+ کار جدید..." class="w-full bg-transparent border-none px-3 py-2 text-sm focus:ring-0 text-gray-700 dark:text-gray-200 placeholder-gray-400 outline-none font-medium">
                    </form>
                </div>
                
                <!-- ظهر -->
                <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-3xl border border-white/60 dark:border-white/5 shadow-sm flex flex-col overflow-hidden">
                    <div class="p-4 bg-orange-50/50 dark:bg-orange-900/10 border-b border-white/40 dark:border-white/5">
                        <h3 class="font-bold text-orange-700 dark:text-orange-500">ظهر</h3>
                    </div>
                    <div class="p-4 flex-1 space-y-3">
                        @foreach($tasksBySlot['noon'] ?? [] as $task)
                            <div class="group bg-white dark:bg-gray-800 p-3 rounded-xl border border-gray-100 dark:border-white/5 shadow-sm flex items-center justify-between gap-2 transition-all hover:shadow-md">
                                <div class="flex items-center gap-2 flex-1 min-w-0">
                                    <input type="checkbox" wire:click="toggleTask({{ $task->id }})" {{ $task->status === 'completed' ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 cursor-pointer shrink-0">
                                    <p class="text-sm font-medium truncate {{ $task->status === 'completed' ? 'text-gray-400 line-through' : 'text-gray-800 dark:text-gray-200' }}">{{ $task->title }}</p>
                                </div>
                                <button wire:click="deleteTask({{ $task->id }})" class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-red-500 transition-all p-1 shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <form wire:submit.prevent="addTask('noon')" class="p-3 border-t border-gray-100/50 dark:border-white/5 bg-gray-50/50 dark:bg-black/10">
                        <input type="text" wire:model="newTitles.noon" placeholder="+ کار جدید..." class="w-full bg-transparent border-none px-3 py-2 text-sm focus:ring-0 text-gray-700 dark:text-gray-200 placeholder-gray-400 outline-none font-medium">
                    </form>
                </div>

                <!-- شب -->
                <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-3xl border border-white/60 dark:border-white/5 shadow-sm flex flex-col overflow-hidden">
                    <div class="p-4 bg-indigo-50/50 dark:bg-indigo-900/10 border-b border-white/40 dark:border-white/5">
                        <h3 class="font-bold text-indigo-700 dark:text-indigo-400">شب</h3>
                    </div>
                    <div class="p-4 flex-1 space-y-3">
                        @foreach($tasksBySlot['night'] ?? [] as $task)
                            <div class="group bg-white dark:bg-gray-800 p-3 rounded-xl border border-gray-100 dark:border-white/5 shadow-sm flex items-center justify-between gap-2 transition-all hover:shadow-md">
                                <div class="flex items-center gap-2 flex-1 min-w-0">
                                    <input type="checkbox" wire:click="toggleTask({{ $task->id }})" {{ $task->status === 'completed' ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 cursor-pointer shrink-0">
                                    <p class="text-sm font-medium truncate {{ $task->status === 'completed' ? 'text-gray-400 line-through' : 'text-gray-800 dark:text-gray-200' }}">{{ $task->title }}</p>
                                </div>
                                <button wire:click="deleteTask({{ $task->id }})" class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-red-500 transition-all p-1 shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <form wire:submit.prevent="addTask('night')" class="p-3 border-t border-gray-100/50 dark:border-white/5 bg-gray-50/50 dark:bg-black/10">
                        <input type="text" wire:model="newTitles.night" placeholder="+ کار جدید..." class="w-full bg-transparent border-none px-3 py-2 text-sm focus:ring-0 text-gray-700 dark:text-gray-200 placeholder-gray-400 outline-none font-medium">
                    </form>
                </div>
            </div>
        @endif

        <!-- حالت هفتگی -->
        @if($timeframe === 'weekly')
            <div class="grid grid-cols-1 md:grid-cols-7 gap-3 h-full min-h-[400px] animate-fade-in">
                @foreach(['sat' => 'شنبه', 'sun' => 'یکشنبه', 'mon' => 'دوشنبه', 'tue' => 'سه‌شنبه', 'wed' => 'چهارشنبه', 'thu' => 'پنجشنبه', 'fri' => 'جمعه'] as $slot => $dayName)
                    <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-2xl border border-white/60 dark:border-white/5 shadow-sm flex flex-col overflow-hidden">
                        <div class="p-3 border-b border-gray-100/50 dark:border-white/5 text-center">
                            <span class="font-bold text-sm text-gray-700 dark:text-gray-300">{{ $dayName }}</span>
                        </div>
                        <div class="p-2 flex-1 space-y-2">
                            @foreach($tasksBySlot[$slot] ?? [] as $task)
                                <div class="group bg-white dark:bg-gray-800 p-2 rounded-lg border border-gray-100 dark:border-white/5 shadow-sm flex items-center justify-between gap-1">
                                    <div class="flex items-center gap-1.5 flex-1 min-w-0">
                                        <input type="checkbox" wire:click="toggleTask({{ $task->id }})" {{ $task->status === 'completed' ? 'checked' : '' }} class="w-3 h-3 text-indigo-600 rounded border-gray-300 cursor-pointer shrink-0">
                                        <p class="text-[11px] font-medium truncate {{ $task->status === 'completed' ? 'text-gray-400 line-through' : 'text-gray-800 dark:text-gray-200' }}">{{ $task->title }}</p>
                                    </div>
                                    <button wire:click="deleteTask({{ $task->id }})" class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-red-500 transition-all p-0.5 shrink-0">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        <form wire:submit.prevent="addTask('{{ $slot }}')" class="p-2 border-t border-gray-100/50 dark:border-white/5 bg-gray-50/50 dark:bg-black/10">
                            <input type="text" wire:model="newTitles.{{ $slot }}" placeholder="+ کار..." class="w-full bg-transparent border-none p-1 text-xs focus:ring-0 text-gray-700 dark:text-gray-200 placeholder-gray-400 outline-none font-medium text-center">
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- حالت ماهانه -->
        @if($timeframe === 'monthly')
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 h-full min-h-[400px] animate-fade-in">
                @foreach(['week1' => 'هفته اول', 'week2' => 'هفته دوم', 'week3' => 'هفته سوم', 'week4' => 'هفته چهارم'] as $slot => $weekName)
                    <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-2xl border border-white/60 dark:border-white/5 shadow-sm flex flex-col overflow-hidden">
                        <div class="p-4 bg-gray-50/50 dark:bg-black/20 border-b border-white/40 dark:border-white/5">
                            <h3 class="font-bold text-gray-700 dark:text-gray-300">{{ $weekName }}</h3>
                        </div>
                        <div class="p-4 flex-1 space-y-2">
                            @foreach($tasksBySlot[$slot] ?? [] as $task)
                                <div class="group bg-white dark:bg-gray-800 p-2 rounded-lg border border-gray-100 dark:border-white/5 shadow-sm flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2 flex-1 min-w-0">
                                        <input type="checkbox" wire:click="toggleTask({{ $task->id }})" {{ $task->status === 'completed' ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 rounded border-gray-300 cursor-pointer shrink-0">
                                        <p class="text-xs font-medium truncate {{ $task->status === 'completed' ? 'text-gray-400 line-through' : 'text-gray-800 dark:text-gray-200' }}">{{ $task->title }}</p>
                                    </div>
                                    <button wire:click="deleteTask({{ $task->id }})" class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-red-500 transition-all p-1 shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        <form wire:submit.prevent="addTask('{{ $slot }}')" class="p-3 border-t border-gray-100/50 dark:border-white/5 bg-gray-50/50 dark:bg-black/10">
                            <input type="text" wire:model="newTitles.{{ $slot }}" placeholder="+ افزودن کار..." class="w-full bg-transparent border-none px-2 py-1 text-sm focus:ring-0 text-gray-700 dark:text-gray-200 placeholder-gray-400 outline-none font-medium">
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>