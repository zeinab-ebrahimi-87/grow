<div class="max-w-7xl mx-auto" wire:poll.60s>
    @if(!$hasWorkspace)
        <div class="text-center p-10 bg-white dark:bg-gray-800 rounded-3xl">
            <h2 class="text-xl font-bold">فضای کاری یافت نشد.</h2>
            <p class="text-gray-500 mt-2">لطفا یک بار خارج و دوباره وارد شوید.</p>
        </div>
    @else
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">بازگشت دوباره، {{ $userName }}! 👋</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">امروز یک قدم دیگر به نسخه بهتر خودت نزدیک‌تر شو.</p>
            </div>
            <div class="text-sm bg-white/60 dark:bg-white/5 backdrop-blur-md border border-white/50 dark:border-white/10 py-2 px-4 rounded-2xl text-gray-700 dark:text-gray-300 shadow-sm">
             {{ \App\Support\DateHelper::format(now(), 'l, d F Y') }}
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            
            <div class="md:col-span-2 lg:col-span-2 bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl p-6 rounded-3xl border border-white/60 dark:border-white/5 shadow-sm flex flex-col relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/10 dark:bg-indigo-500/20 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
                
                <div class="flex items-center justify-between mb-6 z-10 relative">
                    <h3 class="font-bold text-gray-800 dark:text-gray-200">روند پیشرفت شما</h3>
                    <div class="flex gap-1 bg-gray-100/50 dark:bg-black/20 p-1 rounded-xl">
                        <button wire:click="setPeriod('daily')" class="px-3 py-1 text-xs font-bold rounded-lg transition-colors {{ $chartPeriod === 'daily' ? 'bg-white dark:bg-gray-700 text-indigo-600 shadow-sm' : 'text-gray-500 hover:text-gray-700 dark:hover:text-gray-300' }}">روزانه</button>
                        <button wire:click="setPeriod('weekly')" class="px-3 py-1 text-xs font-bold rounded-lg transition-colors {{ $chartPeriod === 'weekly' ? 'bg-white dark:bg-gray-700 text-indigo-600 shadow-sm' : 'text-gray-500 hover:text-gray-700 dark:hover:text-gray-300' }}">هفتگی</button>
                        <button wire:click="setPeriod('monthly')" class="px-3 py-1 text-xs font-bold rounded-lg transition-colors {{ $chartPeriod === 'monthly' ? 'bg-white dark:bg-gray-700 text-indigo-600 shadow-sm' : 'text-gray-500 hover:text-gray-700 dark:hover:text-gray-300' }}">ماهانه</button>
                    </div>
                </div>

                <div class="relative h-48 w-full z-10" wire:key="chart-container-{{ $chartKey }}">
                    <canvas id="progressChart"></canvas>
                </div>
            </div>

            <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl p-6 rounded-3xl border border-white/60 dark:border-white/5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center gap-3 text-indigo-500 bg-indigo-50 dark:bg-indigo-500/10 w-fit p-2.5 rounded-2xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-4">میانگین پیشرفت اهداف</p>
                    <div class="flex items-baseline gap-2 mt-1">
                        <span class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $avgProgress }}%</span>
                    </div>
                </div>
            </div>

            <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl p-6 rounded-3xl border border-white/60 dark:border-white/5 shadow-sm flex flex-col justify-between">
                <div class="flex items-center gap-3 text-orange-500 bg-orange-50 dark:bg-orange-500/10 w-fit p-2.5 rounded-2xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"></path></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-4">زنجیره استمرار (بیشترین)</p>
                    <div class="flex items-baseline gap-2 mt-1">
                        <span class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $maxStreak }}</span>
                        <span class="text-sm text-gray-500">روز</span>
                    </div>
                </div>
            </div>

            <div class="md:col-span-1 lg:col-span-1 bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl p-6 rounded-3xl border border-white/60 dark:border-white/5 shadow-sm flex flex-col">
                <h3 class="font-bold text-gray-800 dark:text-gray-200 mb-4 flex justify-between items-center">
                    وظایف امروز
                    <span class="text-xs bg-indigo-50 text-indigo-600 px-2 py-1 rounded-md">{{ $completedTasks }}/{{ $totalTasks }}</span>
                </h3>
                <div class="space-y-3 flex-1">
                    @forelse($todayTasks as $task)
                        <div class="flex items-start gap-3 p-2 rounded-xl hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                            <div class="w-5 h-5 mt-0.5 rounded-md border {{ $task->status === 'completed' ? 'bg-indigo-600 border-indigo-600' : 'border-gray-300' }} flex items-center justify-center shrink-0">
                                @if($task->status === 'completed')
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                @endif
                            </div>
                            <span class="text-sm {{ $task->status === 'completed' ? 'text-gray-400 line-through' : 'text-gray-700 dark:text-gray-300 font-medium' }}">{{ $task->title }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400 text-center mt-4">وظیفه‌ای برای امروز ثبت نشده.</p>
                    @endforelse
                </div>
            </div>

            <div class="md:col-span-2 lg:col-span-2 bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl p-6 rounded-3xl border border-white/60 dark:border-white/5 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-gray-800 dark:text-gray-200 mb-2">وضعیت عادت‌های امروز</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">شما امروز به {{ $completedHabitsToday }} از {{ $totalHabits }} عادت خود عمل کرده‌اید.</p>
                </div>
                
                <div class="mt-4">
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 overflow-hidden">
                        @php $habitPercent = $totalHabits > 0 ? ($completedHabitsToday / $totalHabits) * 100 : 0; @endphp
                        <div class="bg-green-500 h-3 rounded-full transition-all duration-1000" style="width: {{ $habitPercent }}%"></div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-1 lg:col-span-1 bg-gradient-to-br from-indigo-600 to-purple-700 p-6 rounded-3xl shadow-lg relative overflow-hidden flex flex-col justify-center">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
                <div class="relative z-10">
                    <h3 class="text-lg font-bold text-white mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        دستیار هوشمند
                    </h3>
                    <p class="text-indigo-100 text-xs leading-relaxed mb-4">از تحلیل‌های هوشمند AI برای بهبود عملکرد خود استفاده کنید.</p>
                    <a href="/ai" class="inline-block bg-white text-indigo-700 px-4 py-2 rounded-xl font-bold text-sm shadow-sm hover:bg-gray-50 transition-colors">مشاهده</a>
                </div>
            </div>

        </div>
    @endif
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let myChart = null;

        function renderLineChart(labels, data) {
            const canvas = document.getElementById('progressChart');
            if (!canvas) return;

            if (myChart) {
                myChart.destroy();
            }

            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(99, 102, 241, 0.5)');
            gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

            myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'درصد پیشرفت',
                        data: data,
                        borderColor: '#6366f1',
                        backgroundColor: gradient,
                        tension: 0.4,
                        fill: true,
                        borderWidth: 3,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#6366f1',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.9)',
                            titleFont: { family: 'Vazirmatn' },
                            bodyFont: { family: 'Vazirmatn' },
                            padding: 12,
                            cornerRadius: 12,
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y + '% تکمیل شده';
                                }
                            }
                        }
                    },
                    scales: {
                        y: { display: false, beginAtZero: true, max: 100 },
                        x: { grid: { display: false }, ticks: { font: { family: 'Vazirmatn', size: 11 }, color: '#9ca3af' } }
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderLineChart(@json($chartLabels), @json($chartData));
        });

        document.addEventListener('livewire:init', () => {
            Livewire.on('update-chart', (event) => {
                renderLineChart(event[0].labels, event[0].data);
            });
        });
    </script>
@endpush