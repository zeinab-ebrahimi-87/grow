<?php
/**
 * index.php — داشبورد اصلی GROW
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/ui.php';

// ========== داده‌ها ==========
$today    = date('Y-m-d');
$today_ts = strtotime($today);

// 1. چک‌لیست امروز — اول اطمینان از وجود instance برای روتین‌های امروز
$today_weekday = (int)date('w'); // 0=Sunday
// تبدیل به شنبه=0: در PHP، شنبه = 6 است؛ پس فرمول: (w + 1) % 7
$weekday_fa = ($today_weekday + 1) % 7;

// روتین‌های فعال که امروز باید اعمال بشن
$routines = fetch_all(
    "SELECT * FROM checklist_templates 
     WHERE is_active = 1 
     AND (is_routine = 0 OR FIND_IN_SET(?, routine_days))
     ORDER BY sort_order, id",
    [(string)$weekday_fa]
);

// ساخت instance برای هر روتین اگه نبود
foreach ($routines as $r) {
    $exists = fetch_one(
        "SELECT id FROM checklist_instances WHERE template_id = ? AND date = ?",
        [$r['id'], $today]
    );
    if (!$exists) {
        q(
            "INSERT INTO checklist_instances (template_id, date, period, status) VALUES (?,?,?, 'pending')",
            [$r['id'], $today, $r['type']]
        );
    }
}

// واکشی چک‌لیست امروز
$today_items = fetch_all(
    "SELECT ci.*, ct.title 
     FROM checklist_instances ci
     JOIN checklist_templates ct ON ct.id = ci.template_id
     WHERE ci.date = ?
     ORDER BY ci.status = 'done' ASC, ct.sort_order, ci.id",
    [$today]
);

$total_items = count($today_items);
$done_items  = 0;
foreach ($today_items as $it) if ($it['status'] === 'done') $done_items++;
$progress_pct = pct($done_items, $total_items);

// 2. آمار زنجیره (streak)
$streak = compute_streak();

// 3. امتیاز دیروز
$yesterday = date('Y-m-d', strtotime('-1 day'));
$y_score = fetch_val(
    "SELECT score FROM reviews WHERE period='daily' AND review_date = ?",
    [$yesterday]
);
$y_score = $y_score ? (int)$y_score : null;

// 4. داده‌ی نمودار ۷ روز اخیر
$chart_data = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $row = fetch_one(
        "SELECT 
            SUM(status='done') AS done,
            COUNT(*) AS total
         FROM checklist_instances
         WHERE date = ?",
        [$d]
    );
    $t = (int)($row['total'] ?? 0);
    $dn = (int)($row['done'] ?? 0);
    $chart_data[] = [
        'date'  => $d,
        'label' => jdate_fa($d, 'j M'),
        'pct'   => pct($dn, $t),
    ];
}

// 5. آیا مرور دیشب انجام شده؟
$has_review_today = (bool)fetch_one(
    "SELECT id FROM reviews WHERE period='daily' AND review_date = ?",
    [$today]
);

// ========== شروع رندر ==========
$page_title    = 'داشبورد';
$page_subtitle = APP_TAGLINE;
$active_nav    = 'dashboard';

require __DIR__ . '/includes/header.php';
?>

<!-- ========== کارت خوش‌آمد ========== -->
<?php
// پیام هوشمند بر اساس ساعت روز و پیشرفت
$hour = (int)date('H');
$greeting = 'سلام';
if ($hour >= 5 && $hour < 12) $greeting = 'صبح بخیر';
elseif ($hour >= 12 && $hour < 17) $greeting = 'ظهر بخیر';
elseif ($hour >= 17 && $hour < 21) $greeting = 'عصر بخیر';
else $greeting = 'شب بخیر';

// پیام اصلی
$welcome_msg = '';
if ($progress_pct >= 100) {
    $welcome_msg = '🎉 عالیه! امروز همه چیز رو انجام دادی. به خودت افتخار کن.';
} elseif ($progress_pct >= 50) {
    $welcome_msg = '💪 نصفه راه رو رفتی! ادامه بده.';
} elseif ($progress_pct > 0) {
    $welcome_msg = '🌱 شروع کردی! همین مسیر رو ادامه بده.';
} elseif ($total_items > 0) {
    $welcome_msg = '✨ یه روز جدید، یه فرصت جدید. شروع کن!';
} else {
    $welcome_msg = '✨ امروز چک‌لیستی نداری. وقتشه یکی بسازی!';
}

// پیام اضافه اگه نزدیک پایان روز هست
if ($hour >= 21 && !$has_review_today && $total_items > 0) {
    $welcome_msg = '🌙 وقتشه امروزت رو مرور کنی. چند دقیقه وقت بذار.';
}
?>

<div class="welcome-content">
    <div class="welcome-title"><?= $greeting ?> <?= e(USER_NAME) ?> 👋</div>
    <div class="welcome-sub">
        <?= icon('calendar', 16) ?>
        <span><?= e(jdate_fa(date('Y-m-d'), 'l j F Y')) ?></span>
    </div>
    <p style="opacity:0.95;margin-bottom:24px;font-size:15px;max-width:520px;line-height:1.9;">
        <?= $welcome_msg ?>
    </p>
    <div class="flex gap-2" style="flex-wrap:wrap;">
        <a href="<?= APP_URL ?>pages/checklists.php" class="welcome-cta">
            <?= icon('list', 18) ?>
            <span>رفتن به چک‌لیست</span>
        </a>
        <a href="<?= APP_URL ?>pages/analytics.php" class="welcome-cta" style="background:rgba(255,255,255,0.15);color:#fff;backdrop-filter:blur(8px);">
            <?= icon('chart', 18) ?>
            <span>تحلیل پیشرفت</span>
        </a>
    </div>
</div>

<!-- ========== کارت‌های آمار ========== -->
<div class="grid grid-4 mb-6">
    <?= stat_card(
        'clipboard',
        fa_num($done_items) . '/' . fa_num($total_items),
        'چک‌لیست امروز',
        'green'
    ) ?>
    <?= stat_card(
        'flame',
        fa_num($streak) . ' روز',
        'روزهای متوالی',
        'amber'
    ) ?>
    <?= stat_card(
        'star',
        $y_score !== null ? fa_num($y_score) . '/۱۰' : '—',
        'امتیاز دیروز',
        'blue'
    ) ?>
    <?= stat_card(
        'target',
        fa_num((int)fetch_val("SELECT COUNT(*) FROM goals WHERE status IN ('pending','in_progress')")),
        'اهداف فعال',
        'red'
    ) ?>
</div>

<!-- ========== نوار پیشرفت روز ========== -->
<div class="card mb-6">
    <div class="card-header">
        <div>
            <div class="card-title"><?= icon('chart', 20) ?> پیشرفت امروز</div>
            <div class="card-subtitle"><?= fa_num($done_items) ?> از <?= fa_num($total_items) ?> آیتم انجام شده</div>
        </div>
        <div style="font-size:22px;font-weight:700;color:var(--green-600);direction:ltr;">
            <?= fa_num($progress_pct) ?>٪
        </div>
    </div>
    <div class="progress progress-lg">
        <div class="progress-bar" style="width:<?= $progress_pct ?>%"></div>
    </div>
</div>

<!-- ========== چک‌لیست امروز ========== -->
<div class="card mb-6">
    <div class="card-header">
        <div>
            <div class="card-title"><?= icon('list', 20) ?> چک‌لیست امروز</div>
            <div class="card-subtitle"><?= fa_num($done_items) ?> از <?= fa_num($total_items) ?> انجام شده</div>
        </div>
        <a href="<?= APP_URL ?>pages/checklists.php" class="btn btn-ghost btn-sm">
            مشاهده همه
            <?= icon('arrow-left', 15) ?>
        </a>
    </div>

    <?php if (empty($today_items)): ?>
        <?= empty_state(
            'inbox',
            'هنوز چک‌لیستی نداری',
            'اولین قالب چک‌لیستت رو بساز تا هر روز خودکار بیاد اینجا.',
            '<a href="' . APP_URL . 'pages/checklists.php" class="btn btn-primary">'
                . icon('plus', 18) . ' ساخت چک‌لیست</a>'
        ) ?>
    <?php else: ?>
        <div id="todayChecklist">
            <?php foreach ($today_items as $it): ?>
                <div class="checklist-item <?= e($it['status']) ?>" data-id="<?= (int)$it['id'] ?>">
                    <div class="checklist-title">
                        <?= e($it['title']) ?>
                        <?php if ($it['reason']): ?>
                            <div class="checklist-reason">
                                <?= icon('info', 12) ?>
                                <span><?= e($it['reason']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?= checklist_status_buttons((int)$it['id'], $it['status']) ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ========== دکمه مرور شبانه ========== -->
<?php if (!$has_review_today && $total_items > 0): ?>
    <div class="card mb-6" style="background:linear-gradient(135deg,var(--blue-50),var(--green-50));border:1px solid var(--green-200);">
        <div class="flex items-center justify-between gap-4" style="flex-wrap:wrap;">
            <div class="flex items-center gap-3">
                <div style="width:48px;height:48px;border-radius:50%;background:var(--blue-500);color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <?= icon('moon', 24) ?>
                </div>
                <div>
                    <div style="font-weight:700;font-size:16px;margin-bottom:2px;">مرور شبانه</div>
                    <div class="text-muted text-sm">امروز رو مرور کن و فردا رو بهتر بساز.</div>
                </div>
            </div>
            <a href="<?= APP_URL ?>pages/reviews.php?period=daily" class="btn btn-primary btn-lg">
                <?= icon('moon', 18) ?>
                شروع مرور
            </a>
        </div>
    </div>
<?php endif; ?>

<!-- ========== نمودار ۷ روز اخیر ========== -->
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title"><?= icon('trending-up', 20) ?> ۷ روز اخیر</div>
            <div class="card-subtitle">درصد انجام چک‌لیست‌ها</div>
        </div>
        <a href="<?= APP_URL ?>pages/analytics.php" class="btn btn-ghost btn-sm">
            تحلیل کامل
            <?= icon('arrow-left', 15) ?>
        </a>
    </div>
    <div class="chart-container-sm" style="position:relative;height:220px;">
        <canvas id="miniChart"></canvas>
    </div>
</div>

<!-- ========== اسکریپت‌ها ========== -->
<script>
    window.CHART_DATA = <?= json_encode($chart_data, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script>
// منطق دکمه‌های وضعیت در داشبورد
document.addEventListener('DOMContentLoaded', function() {
    // ========== دکمه‌های وضعیت ==========
    document.querySelectorAll('.status-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const instanceId = parseInt(this.dataset.instanceId, 10);
            const status = this.dataset.status;
            const group = this.closest('.status-group');
            const item = this.closest('.checklist-item');

            // اگه done یا pending → مستقیم بفرست
            if (status === 'done' || status === 'pending') {
                await saveStatus(instanceId, status, '');
                return;
            }

            // partial / not_done → باز کردن Modal دلیل
            openReasonModal(instanceId, status);
        });
    });

    // ========== Modal دلیل ==========
    let currentModalData = null;

    function openReasonModal(instanceId, status) {
        currentModalData = { instanceId, status };

        const title = status === 'partial' 
            ? 'چرا نصفه موند؟' 
            : 'چرا انجام نشد؟';
        
        const modalTitle = document.querySelector('#reasonModal .modal-title');
        if (modalTitle) modalTitle.textContent = title;
        
        const reasonInput = document.getElementById('reasonInput');
        if (reasonInput) reasonInput.value = '';
        
        GROW.openModal('reasonModal');
        setTimeout(() => reasonInput?.focus(), 100);
    }

    // ذخیره دلیل
    const saveReasonBtn = document.getElementById('saveReasonBtn');
    if (saveReasonBtn) {
        saveReasonBtn.addEventListener('click', async function() {
            const reason = document.getElementById('reasonInput').value.trim();
            if (reason.length < 2) {
                GROW.toast('لطفاً دلیل رو بنویس (حداقل ۲ کاراکتر)', 'warn');
                return;
            }
            if (currentModalData) {
                await saveStatus(currentModalData.instanceId, currentModalData.status, reason);
                GROW.closeModal('reasonModal');
            }
        });
    }

    // ========== تابع ذخیره وضعیت ==========
    async function saveStatus(instanceId, status, reason) {
        try {
            const res = await GROW.ajax(GROW.CONFIG.APP_URL + 'actions/checklist_toggle.php', {
                body: JSON.stringify({ instance_id: instanceId, status, reason })
            });

            if (!res.ok) {
                GROW.toast(res.error || 'خطا', 'error');
                return;
            }

            // آپدیت UI
            const item = document.querySelector(`.checklist-item[data-id="${instanceId}"]`);
            if (item) {
                item.classList.remove('done', 'partial', 'not_done', 'pending');
                item.classList.add(status);

                // آپدیت دکمه‌ها
                item.querySelectorAll('.status-btn').forEach(b => {
                    b.classList.remove('active-done', 'active-partial', 'active-not_done');
                });
                const activeBtn = item.querySelector(`.status-btn[data-status="${status}"]`);
                if (activeBtn) {
                    const cls = status === 'done' ? 'active-done' 
                             : status === 'partial' ? 'active-partial' 
                             : status === 'not_done' ? 'active-not_done' : '';
                    if (cls) activeBtn.classList.add(cls);
                }

                // آپدیت reason نمایش داده شده
                const titleEl = item.querySelector('.checklist-title');
                const existingReason = titleEl.querySelector('.checklist-reason');
                if (existingReason) existingReason.remove();
                if (reason) {
                    const reasonDiv = document.createElement('div');
                    reasonDiv.className = 'checklist-reason';
                    reasonDiv.innerHTML = GROW.icon ? '' : '';
                    titleEl.appendChild(reasonDiv);
                    reasonDiv.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4M12 8h.01"/></svg><span>' + reason + '</span>';
                }
            }

            // آپدیت آمار
            if (res.stats) updateStatsUI(res.stats);

            // Toast
            const messages = {
                done: '✅ انجام شد!',
                partial: '🟡 نصفه ثبت شد.',
                not_done: '❌ ثبت شد.',
            };
            GROW.toast(messages[status] || 'ذخیره شد.', status === 'done' ? 'success' : status === 'partial' ? 'warn' : 'error');

        } catch (e) {
            GROW.toast('خطای شبکه. دوباره تلاش کن.', 'error');
            console.error(e);
        }
    }

    function updateStatsUI(stats) {
        // آپدیت درصد بزرگ
        const pctEl = document.querySelector('.card .card-header div[style*="direction:ltr"]');
        if (pctEl) pctEl.textContent = GROW.faNum(stats.percent) + '٪';

        // آپدیت progress bar
        const bar = document.querySelector('.card .progress-bar');
        if (bar) bar.style.width = stats.percent + '%';

        // آپدیت تعداد
        const statsDoneEl = document.querySelector('.card .card-title + .card-subtitle');
        // (به‌طور ساده فقط درصد کافیه)
    }
});
</script>

<!-- ========== Modal دلیل ========== -->
<?= modal_start('reasonModal', 'دلیل رو وارد کن') ?>
    <div class="form-group">
        <label class="form-label">چرا؟ <span class="req">*</span></label>
        <textarea class="form-textarea" id="reasonInput" placeholder="مثلاً: وقت کم آوردم، حواسم پرت شد..."></textarea>
        <div class="form-hint">صادق باش! این به آینده‌ی تو کمک می‌کنه. 💚</div>
    </div>
<?= modal_end(
    '<button type="button" class="btn btn-secondary" data-close-modal="reasonModal">لغو</button>' .
    '<button type="button" class="btn btn-primary" id="saveReasonBtn">' . icon('save', 18) . ' ذخیره</button>'
) ?>

<!-- ========== نمودار ۷ روز اخیر ========== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (!window.CHART_DATA || !document.getElementById('miniChart')) return;

    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const data = window.CHART_DATA;

    new Chart(document.getElementById('miniChart'), {
        type: 'line',
        data: {
            labels: data.map(d => d.label),
            datasets: [{
                label: 'درصد انجام',
                data: data.map(d => d.pct),
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#10B981',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    rtl: true,
                    backgroundColor: isDark ? '#1F2630' : '#fff',
                    titleColor: isDark ? '#E6EDF3' : '#111827',
                    bodyColor: isDark ? '#8B949E' : '#6B7280',
                    borderColor: isDark ? '#30363D' : '#E5E7EB',
                    borderWidth: 1,
                    padding: 12,
                    callbacks: {
                        label: (ctx) => ' ' + ctx.parsed.y + '٪'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: { 
                        callback: v => v + '٪',
                        color: isDark ? '#8B949E' : '#6B7280',
                        font: { family: 'Vazirmatn' }
                    },
                    grid: { color: isDark ? '#30363D' : '#F3F4F6' }
                },
                x: {
                    ticks: { 
                        color: isDark ? '#8B949E' : '#6B7280',
                        font: { family: 'Vazirmatn' }
                    },
                    grid: { display: false }
                }
            }
        }
    });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>