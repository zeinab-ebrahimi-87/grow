/* =========================================================
   GROW — charts.js
   نمودارهای تحلیل
   ========================================================= */

(function () {
    'use strict';

    if (!window.Chart) return;

    // تنظیمات پیش‌فرض
    Chart.defaults.font.family = 'Vazirmatn, Tahoma, sans-serif';
    Chart.defaults.font.size = 12;
    Chart.defaults.plugins.legend.rtl = true;
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.padding = 16;
    Chart.defaults.plugins.tooltip.rtl = true;

    const isDark = () => document.documentElement.getAttribute('data-theme') === 'dark';
    const gridColor = () => isDark() ? '#30363D' : '#F3F4F6';
    const textColor = () => isDark() ? '#8B949E' : '#6B7280';

    const COLORS = {
        green: '#10B981',
        blue: '#3B82F6',
        amber: '#F59E0B',
        red: '#EF4444',
        purple: '#8B5CF6',
    };

    document.addEventListener('DOMContentLoaded', function () {
        if (!window.CHART_DATA) return;

        const data = window.CHART_DATA;

        // ========== 1. نمودار خطی امتیاز ==========
        const scoresCanvas = document.getElementById('chartScores');
        if (scoresCanvas && data.scores && data.scores.length > 0) {
            new Chart(scoresCanvas, {
                type: 'line',
                data: {
                    labels: data.scores.map(d => d.label),
                    datasets: [{
                        label: 'امتیاز',
                        data: data.scores.map(d => d.value),
                        borderColor: COLORS.green,
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: COLORS.green,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true, max: 10,
                            ticks: { color: textColor(), font: { family: 'Vazirmatn' } },
                            grid: { color: gridColor() }
                        },
                        x: {
                            ticks: { color: textColor(), font: { family: 'Vazirmatn' } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // ========== 2. نمودار میله‌ای روزهای هفته ==========
        const weekdayCanvas = document.getElementById('chartWeekday');
        if (weekdayCanvas && data.weekday && data.weekday.length > 0) {
            new Chart(weekdayCanvas, {
                type: 'bar',
                data: {
                    labels: data.weekday.map(d => d.label),
                    datasets: [{
                        label: 'درصد انجام',
                        data: data.weekday.map(d => d.value),
                        backgroundColor: data.weekday.map(d => {
                            if (d.value >= 80) return COLORS.green;
                            if (d.value >= 50) return COLORS.blue;
                            if (d.value >= 25) return COLORS.amber;
                            return COLORS.red;
                        }),
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ' ' + ctx.parsed.y + '٪'
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true, max: 100,
                            ticks: { callback: v => v + '٪', color: textColor() },
                            grid: { color: gridColor() }
                        },
                        x: {
                            ticks: { color: textColor() },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // ========== 3. نمودار دونات ==========
        const donutCanvas = document.getElementById('chartDonut');
        if (donutCanvas && data.donut && data.donut.some(v => v > 0)) {
            new Chart(donutCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['انجام شد', 'نصفه موند', 'انجام نشد', 'در انتظار'],
                    datasets: [{
                        data: data.donut,
                        backgroundColor: [
                            COLORS.green,
                            COLORS.amber,
                            COLORS.red,
                            '#9CA3AF',
                        ],
                        borderColor: isDark() ? '#161B22' : '#fff',
                        borderWidth: 3,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: textColor(), padding: 12 }
                        }
                    }
                }
            });
        }

        // ========== 4. نمودار رادار ==========
        const radarCanvas = document.getElementById('chartRadar');
        if (radarCanvas && data.radar && data.radar.labels && data.radar.labels.length > 2) {
            new Chart(radarCanvas, {
                type: 'radar',
                data: {
                    labels: data.radar.labels,
                    datasets: [{
                        label: 'پیشرفت',
                        data: data.radar.values,
                        backgroundColor: 'rgba(16, 185, 129, 0.2)',
                        borderColor: COLORS.green,
                        borderWidth: 2,
                        pointBackgroundColor: COLORS.green,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        r: {
                            beginAtZero: true, max: 100,
                            ticks: { display: false },
                            pointLabels: { color: textColor(), font: { family: 'Vazirmatn', size: 11 } },
                            grid: { color: gridColor() },
                            angleLines: { color: gridColor() }
                        }
                    }
                }
            });
        }
    });
})();