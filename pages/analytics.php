<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/ui.php';

// ========== تنظیمات ==========
$days = (int) ($_GET['days'] ?? 30);
if (!in_array($days, [7, 30, 90], true)) $days = 30;
$start_date = date('Y-m-d', strtotime("-$days days"));

// ========== داده‌ی نمودارها ==========

// 1. نمودار خطی امتیاز مرورها
$scores_raw = fetch_all(
    "SELECT review_date, score FROM reviews WHERE review_date >= ? ORDER BY review_date",
    [$start_date]
);
$chart_scores = array_map(fn($r) => [
    'label' => jdate_fa($r['review_date'], 'j M'),
    'value' => (int) $r['score'],
    'date' => $r['review_date'],
], $scores_raw);

// 2. نمودار میلهای درصد انجام به تفکیک روز هفته
$weekday_stats = fetch_all(
    "SELECT 
        DAYOFWEEK(date) AS dow,
        SUM(status='done') AS done,
        COUNT(*) AS total
     FROM checklist_instances
     WHERE date >= ?
     GROUP BY DAYOFWEEK(date)",
    [$start_date]
);
$weekday_fa = [
    1 => 'یک‌شنبه', 2 => 'دوشنبه', 3 => 'سه‌شنبه', 4 => 'چهارشنبه',
    5 => 'پنج‌شنبه', 6 => 'جمعه', 7 => 'شنبه',
];
$chart_weekday = [];
foreach ($weekday_stats as $ws) {
    $total = (int) $ws['total'];
    $done = (int) $ws['done'];
    $chart_weekday[] = [
        'label' => $weekday_fa[(int) $ws['dow']] ?? '—',
        'value' => $total > 0 ? round(($done / $total) * 100) : 0,
    ];
}

// 3. نمودار دونات (توزیع وضعیت‌ها)
$status_dist = fetch_one(
    "SELECT 
        SUM(status='done') AS done,
        SUM(status='partial') AS partial,
        SUM(status='not_done') AS not_done,
        SUM(status='pending') AS pending
     FROM checklist_instances WHERE date >= ?",
    [$start_date]
);
$chart_donut = [
    (int) ($status_dist['done'] ?? 0),
    (int) ($status_dist['partial'] ?? 0),
    (int) ($status_dist['not_done'] ?? 0),
    (int) ($status_dist['pending'] ?? 0),
];

// 4. نمودار راداری (اهداف)
$goals_radar = fetch_all(
    "SELECT title, progress FROM goals WHERE status IN ('in_progress', 'pending') ORDER BY progress DESC LIMIT 5"
);
$chart_radar = [
    'labels' => array_column($goals_radar, 'title'),
    'values' => array_map('intval', array_column($goals_radar, 'progress')),
];

// 5. آمار کلیدی
$avg_score = (float) fetch_val(
    "SELECT COALESCE(AVG(score), 0) FROM reviews WHERE review_date >= ?",
    [$start_date]
);
$completion_rate = fetch_val(
    "SELECT CASE WHEN COUNT(*) > 0 THEN ROUND(SUM(status='done') / COUNT(*) * 100) ELSE 0 END
     FROM checklist_instances WHERE date >= ?",
    [$start_date]
);
$streak = compute_streak();
$total_checklist = (int) fetch_val(
    "SELECT COUNT(*) FROM checklist_instances WHERE date >= ?",
    [$start_date]
);

// روند ماه قبل
$prev_start = date('Y-m-d', strtotime('-' . $days * 2 . ' days'));
$prev_avg = (float) fetch_val(
    "SELECT COALESCE(AVG(score), 0) FROM reviews WHERE review_date >= ? AND review_date < ?",
    [$prev_start, $start_date]
);
$score_trend = $prev_avg > 0 ? round((($avg_score - $prev_avg) / $prev_avg) * 100, 1) : 0;

// ========== تنظیمات صفحه ==========
$page_title    = 'تحلیل و پیشرفت';
$page_subtitle = 'داده‌هات رو تبدیل به بینش کن';
$active_nav    = 'analytics';

// دکمه‌های هدر
$page_actions = '<div class="flex gap-2">';
foreach ([7 => '۷ روز', 30 => '۳۰ روز', 90 => '۹۰ روز'] as $d => $label) {
    $active = $days === $d ? 'btn-primary' : 'btn-secondary';
    $page_actions .= '<a href="?days=' . $d . '" class="btn btn-sm ' . $active . '">' . $label . '</a>';
}
$page_actions .= '</div>';

require __DIR__ . '/../includes/header.php';
?>

<!-- ========== کارت‌های آمار ========== -->
<div class="grid grid-4 mb-6">
    <?= stat_card(
        'star',
        fa_num(round($avg_score, 1)) . '/۱۰',
        'میانگین امتیاز',
        'blue',
        ($score_trend >= 0 ? '+' : '') . fa_num(round($score_trend, 1)) . '٪',
        $score_trend >= 0 ? 'up' : 'down'
    ) ?>
    <?= stat_card('check-circle', fa_num((int) $completion_rate) . '٪', 'نرخ انجام', 'green') ?>
    <?= stat_card('flame', fa_num($streak) . ' روز', 'زنجیره‌ی فعلی', 'amber') ?>
    <?= stat_card('clipboard', fa_num($total_checklist), 'کل آیتم‌ها', 'red') ?>
</div>

<!-- ========== 🤖 تحلیل هوشمند ========== -->
<div class="card mb-6" id="aiAnalysisCard">
    <div class="card-header">
        <div>
            <div class="card-title">
                <?= icon('sparkles', 20) ?> تحلیل هوشمند
            </div>
            <div class="card-subtitle">
                داده‌هات رو به یه مربی شخصی نشون بده
            </div>
        </div>
        <button type="button" class="btn btn-primary" id="analyzeBtn">
            <?= icon('sparkles', 18) ?> تحلیل کن
        </button>
    </div>

    <div id="analysisContent">
        <div class="empty" style="padding:32px;">
            <div class="empty-icon"><?= icon('sparkles', 32) ?></div>
            <div class="empty-title">هنوز تحلیلی نداری</div>
            <div class="empty-desc">روی دکمه‌ی «تحلیل کن» بزن تا یه تحلیل شخصی از داده‌های اخیرت بگیری.</div>
        </div>
    </div>
</div>

<!-- ========== نمودارها ========== -->

<!-- ردیف ۱: خطی + میلهای -->
<div class="grid grid-2 mb-6">
    <div class="card">
        <div class="card-title mb-4"><?= icon('trending-up', 20) ?> روند امتیاز مرور</div>
        <div class="chart-container"><canvas id="chartScores"></canvas></div>
    </div>
    <div class="card">
        <div class="card-title mb-4"><?= icon('chart', 20) ?> عملکرد روزهای هفته</div>
        <div class="chart-container"><canvas id="chartWeekday"></canvas></div>
    </div>
</div>

<!-- ردیف ۲: دونات + رادار -->
<div class="grid grid-2 mb-6">
    <div class="card">
        <div class="card-title mb-4"><?= icon('list', 20) ?> توزیع وضعیت‌ها</div>
        <div class="chart-container"><canvas id="chartDonut"></canvas></div>
    </div>
    <div class="card">
        <div class="card-title mb-4"><?= icon('target', 20) ?> پیشرفت اهداف</div>
        <div class="chart-container"><canvas id="chartRadar"></canvas></div>
    </div>
</div>

<!-- ========== اسکریپت نمودارها ========== -->
<script>
window.CHART_DATA = {
    scores: <?= json_encode($chart_scores, JSON_UNESCAPED_UNICODE) ?>,
    weekday: <?= json_encode($chart_weekday, JSON_UNESCAPED_UNICODE) ?>,
    donut: <?= json_encode($chart_donut) ?>,
    radar: <?= json_encode($chart_radar, JSON_UNESCAPED_UNICODE) ?>,
};
</script>
<script src="<?= APP_URL ?>assets/charts.js"></script>

<!-- ========== اسکریپت تحلیل AI ========== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const analyzeBtn = document.getElementById('analyzeBtn');
    const content = document.getElementById('analysisContent');
    const API_URL = '<?= APP_URL ?>actions/analyze_ai.php';

    analyzeBtn.addEventListener('click', async function () {
        this.disabled = true;
        this.innerHTML = '<span class="spinner"></span> در حال تحلیل...';
        
        // skeleton
        content.innerHTML = `
            <div style="padding:20px;">
                <div class="skeleton skeleton-title"></div>
                <div class="skeleton skeleton-text"></div>
                <div class="skeleton skeleton-text"></div>
                <div class="skeleton skeleton-card" style="margin-top:16px;"></div>
            </div>
        `;

        try {
            const res = await GROW.ajax(API_URL, {
                body: JSON.stringify({
                    action: 'analyze',
                    period: '<?= $days === 7 ? 'week' : 'month' ?>'
                })
            });

            if (!res.ok) {
                GROW.toast(res.error || 'خطا', 'error');
                content.innerHTML = '<div class="empty"><div class="empty-title">خطا در تحلیل</div></div>';
                return;
            }

            renderAnalysis(res.analysis, res.source);

        } catch (e) {
            GROW.toast('خطای شبکه', 'error');
            content.innerHTML = '<div class="empty"><div class="empty-title">خطای شبکه</div></div>';
        } finally {
            this.disabled = false;
            this.innerHTML = '<?= icon('sparkles', 18) ?> تحلیل مجدد';
        }
    });

    function renderAnalysis(analysis, source) {
        const sections = [
            { key: 'نقاط_قوت', label: 'نقاط قوت', icon: 'check-circle', color: 'green' },
            { key: 'نقاط_ضعف', label: 'نقاط ضعف', icon: 'info', color: 'red' },
            { key: 'الگوها', label: 'الگوها', icon: 'refresh', color: 'blue' },
            { key: 'پیشنهادات', label: 'پیشنهادات', icon: 'sparkles', color: 'amber' },
        ];

        let html = '';

        // پیام انگیزشی
        if (analysis['پیام_انگیزشی']) {
            html += `
                <div style="background:linear-gradient(135deg, var(--green-500), var(--green-700));color:#fff;padding:24px;border-radius:16px;margin-bottom:16px;text-align:center;">
                    <div style="font-size:32px;margin-bottom:8px;">🌟</div>
                    <div style="font-size:16px;font-weight:600;line-height:1.8;">
                        ${escapeHtml(analysis['پیام_انگیزشی'])}
                    </div>
                </div>
            `;
        }

        // بخش‌ها
        html += '<div class="grid grid-2" style="gap:12px;">';
        sections.forEach(sec => {
            const items = analysis[sec.key] || [];
            if (items.length === 0) return;

            html += `
                <div style="background:var(--${sec.color}-50);border:1px solid var(--${sec.color}-200);border-radius:12px;padding:16px;">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;font-weight:700;color:var(--${sec.color}-700);font-size:14px;">
                        ${getIcon(sec.icon)}
                        <span>${sec.label}</span>
                    </div>
                    <ul style="margin:0;padding-right:20px;font-size:13px;line-height:1.8;color:var(--text);">
                        ${items.map(item => `<li>${escapeHtml(item)}</li>`).join('')}
                    </ul>
                </div>
            `;
        });
        html += '</div>';

        // دکمه‌ی ذخیره + منبع
        html += `
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:8px;">
                <span style="font-size:12px;color:var(--text-3);">
                    منبع: ${source === 'ai' ? '🤖 هوش مصنوعی' : '📊 تحلیل محلی'}
                </span>
                <button type="button" class="btn btn-secondary btn-sm" onclick="saveAnalysis()">
                    <?= icon('save', 14) ?> ذخیره تحلیل
                </button>
            </div>
        `;

        content.innerHTML = html;
        window._lastAnalysis = analysis;
    }

    window.saveAnalysis = async function () {
        if (!window._lastAnalysis) return;
        
        try {
            const res = await GROW.ajax(API_URL, {
                body: JSON.stringify({
                    action: 'save',
                    period: 'month',
                    analysis: window._lastAnalysis
                })
            });

            if (res.ok) {
                GROW.toast('تحلیل ذخیره شد.', 'success');
            } else {
                GROW.toast(res.error || 'خطا', 'error');
            }
        } catch (e) {
            GROW.toast('خطای شبکه', 'error');
        }
    };

    function getIcon(name) {
        const icons = {
            'check-circle': '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            'info': '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4M12 8h.01"/></svg>',
            'refresh': '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>',
            'sparkles': '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>',
        };
        return icons[name] || '';
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // اضافه کردن استایل spinner
    const style = document.createElement('style');
    style.textContent = `
        .spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-left: 6px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    `;
    document.head.appendChild(style);
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>