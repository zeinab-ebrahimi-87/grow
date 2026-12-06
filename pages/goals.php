<?php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/ui.php';

$today = date('Y-m-d');
$active_tab = in_array($_GET['type'] ?? '', ['daily', 'weekly', 'monthly'], true)
    ? $_GET['type'] : 'weekly';

// ========== واکشی همه‌ی اهداف ==========
$all_goals = fetch_all(
    "SELECT g.*, 
        (SELECT COUNT(*) FROM goals c WHERE c.parent_id = g.id) AS children_count
     FROM goals g
     ORDER BY 
        CASE g.status 
            WHEN 'in_progress' THEN 1
            WHEN 'pending' THEN 2
            WHEN 'done' THEN 3
            WHEN 'failed' THEN 4
            WHEN 'canceled' THEN 5
        END,
        g.progress DESC,
        g.created_at DESC"
);

// جدا کردن بر اساس type
$goals_by_type = ['daily' => [], 'weekly' => [], 'monthly' => []];
foreach ($all_goals as $g) {
    $goals_by_type[$g['type']][] = $g;
}

// آمار
$stats = [
    'total'       => count($all_goals),
    'in_progress' => (int)fetch_val("SELECT COUNT(*) FROM goals WHERE status='in_progress'"),
    'done'        => (int)fetch_val("SELECT COUNT(*) FROM goals WHERE status='done'"),
    'avg_progress'=> (int)fetch_val("SELECT COALESCE(AVG(progress), 0) FROM goals WHERE status IN ('in_progress','pending')"),
];

// برای انتخاب والد در فرم
$parent_options = [];
foreach (['monthly', 'weekly', 'daily'] as $t) {
    foreach ($goals_by_type[$t] as $g) {
        $parent_options[] = $g;
    }
}

// ========== رندر ==========
$page_title    = 'هدف‌گذاری';
$page_subtitle = 'اهداف روزانه، هفتگی و ماهانه';
$active_nav    = 'goals';

$page_actions = '<button type="button" class="btn btn-primary" onclick="openGoalModal()">'
    . icon('plus', 18) . ' هدف جدید</button>';

require __DIR__ . '/../includes/header.php';

// ========== رنگ‌بندی پیشرفت ==========
function progress_color(int $p): string {
    if ($p >= 100) return 'green';
    if ($p >= 66)  return 'green';
    if ($p >= 33)  return 'blue';
    if ($p > 0)    return 'amber';
    return 'red';
}
?>

<!-- ========== کارت‌های آمار ========== -->
<div class="grid grid-4 mb-6">
    <?= stat_card('target', fa_num($stats['total']), 'کل اهداف', 'blue') ?>
    <?= stat_card('clock', fa_num($stats['in_progress']), 'در حال انجام', 'amber') ?>
    <?= stat_card('check-circle', fa_num($stats['done']), 'انجام شده', 'green') ?>
    <?= stat_card('chart', fa_num($stats['avg_progress']) . '٪', 'میانگین پیشرفت', 'red') ?>
</div>

<!-- ========== تب‌ها ========== -->
<?= tabs_start('goals', [
    'daily'   => 'روزانه',
    'weekly'  => 'هفتگی',
    'monthly' => 'ماهانه',
], $active_tab) ?>

<?php foreach (['daily', 'weekly', 'monthly'] as $type):
    $goals = $goals_by_type[$type];
    $is_active_tab = ($active_tab === $type);
?>
    <div class="tab-panel <?= $is_active_tab ? 'active' : '' ?>" 
         data-tab-panel="<?= $type ?>" data-tab-group="goals">

        <?php if (empty($goals)): ?>
            <div class="card">
                <?= empty_state(
                    'target',
                    'هنوز هدف ' . period_label($type) . ' نداری',
                    'اولین هدف ' . period_label($type) . 'ت رو بساز.',
                    '<button type="button" class="btn btn-primary" onclick="openGoalModal(\'' . $type . '\')">'
                        . icon('plus', 18) . ' هدف جدید</button>'
                ) ?>
            </div>
        <?php else: ?>
            <div class="grid" style="grid-template-columns:1fr;gap:12px;">
                <?php foreach ($goals as $g):
                    $p = (int)$g['progress'];
                    $pcolor = progress_color($p);
                ?>
                    <div class="card" data-goal-id="<?= (int)$g['id'] ?>" style="padding:20px;">
                        <div class="flex items-start justify-between gap-3 mb-3" style="flex-wrap:wrap;">
                            <div style="flex:1;min-width:200px;">
                                <div class="flex items-center gap-2" style="flex-wrap:wrap;margin-bottom:4px;">
                                    <h3 style="font-size:16px;font-weight:700;color:var(--text);">
                                        <?= e($g['title']) ?>
                                    </h3>
                                    <?= status_badge($g['status']) ?>
                                    <?php if ($g['children_count'] > 0): ?>
                                        <span class="badge badge-blue" title="زیرهدف">
                                            <?= icon('list', 12) ?> <?= fa_num($g['children_count']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($g['description']): ?>
                                    <p class="text-muted" style="font-size:13px;margin-bottom:8px;">
                                        <?= e($g['description']) ?>
                                    </p>
                                <?php endif; ?>
                                <div class="list-item-meta">
                                    <span><?= icon('calendar', 13) ?> <?= e(jdate_fa($g['start_date'], 'j F')) ?></span>
                                    <?php if ($g['end_date']): ?>
                                        <span>تا <?= e(jdate_fa($g['end_date'], 'j F')) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- دکمه‌های عملیات -->
                            <div class="list-item-actions">
                                <button type="button" class="icon-btn" 
                                        onclick='editGoal(<?= htmlspecialchars(json_encode($g), ENT_QUOTES) ?>)'
                                        title="ویرایش">
                                    <?= icon('edit', 16) ?>
                                </button>
                                <button type="button" class="icon-btn danger" 
                                        onclick="deleteGoal(<?= (int)$g['id'] ?>, '<?= e(addslashes($g['title'])) ?>')"
                                        title="حذف">
                                    <?= icon('trash', 16) ?>
                                </button>
                            </div>
                        </div>

                        <!-- نوار پیشرفت -->
                        <div style="margin-bottom:12px;">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-muted">پیشرفت</span>
                                <span style="font-size:14px;font-weight:700;color:var(--<?= $pcolor === 'green' ? 'green-600' : ($pcolor === 'blue' ? 'blue-600' : ($pcolor === 'amber' ? 'amber-600' : 'red-600')) ?>);direction:ltr;">
                                    <?= fa_num($p) ?>٪
                                </span>
                            </div>
                            <?= progress_bar($p, $pcolor) ?>
                        </div>

                        <!-- دکمه‌های وضعیت -->
                        <div class="flex items-center justify-between gap-2" style="flex-wrap:wrap;">
                            <div class="status-group">
                                <?php 
                                $statuses = [
                                    'in_progress' => ['in_progress', 'در حال انجام', 'active-partial'],
                                    'done'        => ['done', 'انجام شد', 'active-done'],
                                    'failed'      => ['failed', 'شکست', 'active-not_done'],
                                    'canceled'    => ['canceled', 'لغو', ''],
                                ];
                                foreach ($statuses as [$st, $label, $cls]):
                                    $is_active = $g['status'] === $st;
                                ?>
                                    <button type="button" 
                                            class="status-btn <?= $is_active ? $cls : '' ?>"
                                            data-goal-status="<?= $st ?>"
                                            data-goal-id="<?= (int)$g['id'] ?>">
                                        <?= $label ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>

                            <!-- اسلایدر پیشرفت سریع -->
                            <div style="display:flex;align-items:center;gap:8px;min-width:160px;">
                                <input type="range" 
                                       min="0" max="100" step="5" 
                                       value="<?= $p ?>"
                                       class="goal-progress-slider"
                                       data-goal-id="<?= (int)$g['id'] ?>"
                                       style="flex:1;">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

<!-- ========== Modal هدف ========== -->
<?= modal_start('goalModal', 'هدف جدید') ?>
<form id="goalForm" onsubmit="return false;">
    <input type="hidden" name="id" value="0">

    <div class="form-group">
        <label class="form-label">عنوان <span class="req">*</span></label>
        <input type="text" class="form-control" name="title" placeholder="مثلاً: یادگیری Laravel" required>
    </div>

    <div class="form-group">
        <label class="form-label">توضیحات</label>
        <textarea class="form-textarea" name="description" placeholder="اختیاری" style="min-height:60px;"></textarea>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label class="form-label">نوع <span class="req">*</span></label>
            <select class="form-select" name="type">
                <option value="daily">روزانه</option>
                <option value="weekly">هفتگی</option>
                <option value="monthly">ماهانه</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">وضعیت</label>
            <select class="form-select" name="status">
                <option value="in_progress">در حال انجام</option>
                <option value="pending">در انتظار</option>
                <option value="done">انجام شد</option>
                <option value="failed">شکست</option>
                <option value="canceled">لغو شد</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">هدف والد (اختیاری)</label>
        <select class="form-select" name="parent_id">
            <option value="">— بدون والد —</option>
            <?php foreach ($parent_options as $po): ?>
                <option value="<?= (int)$po['id'] ?>">
                    [<?= period_label($po['type']) ?>] <?= e($po['title']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <div class="form-hint">می‌تونی این هدف رو زیرمجموعه‌ی یه هدف بزرگ‌تر کنی.</div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label class="form-label">تاریخ شروع</label>
            <input type="date" class="form-control" name="start_date" value="<?= date('Y-m-d') ?>">
        </div>
        <div class="form-group">
            <label class="form-label">تاریخ پایان</label>
            <input type="date" class="form-control" name="end_date">
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">پیشرفت: <span id="progressValueLabel" style="color:var(--green-600);font-weight:700;">۰٪</span></label>
        <input type="range" name="progress" id="progressSlider" min="0" max="100" step="5" value="0">
    </div>
</form>
<?= modal_end(
    '<button type="button" class="btn btn-secondary" data-close-modal="goalModal">لغو</button>' .
    '<button type="button" class="btn btn-primary" id="saveGoalBtn">' . icon('save', 18) . ' ذخیره</button>'
) ?>

<!-- ========== اسکریپت ========== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('goalForm');
    const saveBtn = document.getElementById('saveGoalBtn');
    const titleEl = document.querySelector('#goalModal .modal-title');
    const progressSlider = document.getElementById('progressSlider');
    const progressLabel = document.getElementById('progressValueLabel');

    // آپدیت لیبل پیشرفت
    if (progressSlider) {
        progressSlider.addEventListener('input', () => {
            progressLabel.textContent = GROW.faNum(progressSlider.value) + '٪';
        });
    }

    // ========== باز کردن Modal ==========
    window.openGoalModal = function(defaultType) {
        form.reset();
        form.querySelector('[name=id]').value = '0';
        form.querySelector('[name=type]').value = defaultType || 'weekly';
        form.querySelector('[name=start_date]').value = '<?= date('Y-m-d') ?>';
        form.querySelector('[name=progress]').value = '0';
        progressLabel.textContent = '۰٪';
        titleEl.textContent = 'هدف جدید';
        GROW.openModal('goalModal');
        setTimeout(() => form.querySelector('[name=title]').focus(), 100);
    };

    // ========== ویرایش ==========
    window.editGoal = function(g) {
        form.reset();
        titleEl.textContent = 'ویرایش هدف';
        form.querySelector('[name=id]').value = g.id;
        form.querySelector('[name=title]').value = g.title;
        form.querySelector('[name=description]').value = g.description || '';
        form.querySelector('[name=type]').value = g.type;
        form.querySelector('[name=status]').value = g.status;
        form.querySelector('[name=parent_id]').value = g.parent_id || '';
        form.querySelector('[name=start_date]').value = g.start_date;
        form.querySelector('[name=end_date]').value = g.end_date || '';
        form.querySelector('[name=progress]').value = g.progress;
        progressLabel.textContent = GROW.faNum(g.progress) + '٪';
        GROW.openModal('goalModal');
    };

    // ========== ذخیره ==========
    saveBtn.addEventListener('click', async function() {
        const title = form.querySelector('[name=title]').value.trim();
        if (title.length < 2) {
            GROW.toast('عنوان حداقل ۲ کاراکتر.', 'warn');
            return;
        }

        const payload = {
            action: 'save',
            id: parseInt(form.querySelector('[name=id]').value, 10),
            title: title,
            description: form.querySelector('[name=description]').value.trim(),
            type: form.querySelector('[name=type]').value,
            status: form.querySelector('[name=status]').value,
            parent_id: form.querySelector('[name=parent_id]').value || null,
            start_date: form.querySelector('[name=start_date]').value,
            end_date: form.querySelector('[name=end_date]').value || null,
            progress: parseInt(form.querySelector('[name=progress]').value, 10),
        };

        saveBtn.disabled = true;
        saveBtn.innerHTML = 'در حال ذخیره...';

        try {
            const res = await GROW.ajax(GROW.CONFIG.APP_URL + 'actions/goal_save.php', {
                body: JSON.stringify(payload)
            });

            if (!res.ok) {
                GROW.toast(res.error || 'خطا', 'error');
                return;
            }

            GROW.toast(res.message, 'success');
            GROW.closeModal('goalModal');
            setTimeout(() => location.reload(), 700);

        } catch (e) {
            GROW.toast('خطای شبکه', 'error');
        } finally {
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<?= icon('save', 18) ?> ذخیره';
        }
    });

    // ========== حذف ==========
    window.deleteGoal = async function(id, title) {
        if (!confirm('هدف «' + title + '» حذف بشه؟')) return;

        try {
            const res = await GROW.ajax(GROW.CONFIG.APP_URL + 'actions/goal_save.php', {
                body: JSON.stringify({ action: 'delete', id })
            });

            if (!res.ok) {
                GROW.toast(res.error || 'خطا', 'error');
                return;
            }

            const row = document.querySelector(`[data-goal-id="${id}"]`);
            if (row) {
                row.style.transition = 'opacity 0.3s';
                row.style.opacity = '0';
                setTimeout(() => row.remove(), 300);
            }
            GROW.toast('هدف حذف شد.', 'success');

        } catch (e) {
            GROW.toast('خطای شبکه', 'error');
        }
    };

    // ========== تغییر وضعیت ==========
    document.querySelectorAll('[data-goal-status]').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id = parseInt(this.dataset.goalId, 10);
            const status = this.dataset.goalStatus;

            try {
                const res = await GROW.ajax(GROW.CONFIG.APP_URL + 'actions/goal_save.php', {
                    body: JSON.stringify({ action: 'change_status', id, status })
                });

                if (!res.ok) {
                    GROW.toast(res.error || 'خطا', 'error');
                    return;
                }

                const statusLabels = {
                    'in_progress': 'در حال انجام',
                    'done': 'انجام شد',
                    'failed': 'شکست',
                    'canceled': 'لغو شد',
                    'pending': 'در انتظار',
                };
                GROW.toast('وضعیت: ' + statusLabels[status], 'info');

            } catch (e) {
                GROW.toast('خطای شبکه', 'error');
            }
        });
    });

    // ========== اسلایدر پیشرفت ==========
    document.querySelectorAll('.goal-progress-slider').forEach(slider => {
        let originalValue = slider.value;
        
        // آپدیت لحظه‌ای نوار پیشرفت
        slider.addEventListener('input', function() {
            const card = this.closest('.card');
            const progressBar = card.querySelector('.progress-bar');
            const valueLabel = card.querySelector('.card [style*="direction:ltr"]');
            const val = parseInt(this.value, 10);
            
            if (progressBar) progressBar.style.width = val + '%';
            if (valueLabel) valueLabel.textContent = GROW.faNum(val) + '٪';
        });

        // ذخیره در پایان کشیدن
        slider.addEventListener('change', async function() {
            const id = parseInt(this.dataset.goalId, 10);
            const progress = parseInt(this.value, 10);

            try {
                const res = await GROW.ajax(GROW.CONFIG.APP_URL + 'actions/goal_save.php', {
                    body: JSON.stringify({ action: 'update_progress', id, progress })
                });

                if (!res.ok) {
                    this.value = originalValue;
                    GROW.toast(res.error || 'خطا', 'error');
                    return;
                }

                originalValue = progress;
                GROW.toast('پیشرفت: ' + GROW.faNum(progress) + '٪', 'success');
                
                // اگه ۱۰۰ شد، رفرش کن تا رنگ‌ها آپدیت بشن
                if (progress === 100 || res.status === 'done') {
                    setTimeout(() => location.reload(), 600);
                }

            } catch (e) {
                this.value = originalValue;
                GROW.toast('خطای شبکه', 'error');
            }
        });
    });
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>