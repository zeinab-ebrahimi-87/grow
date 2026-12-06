<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/ui.php';

$today = date('Y-m-d');

// ========== آمار سریع ==========
$today_total = (int)fetch_val(
    "SELECT COUNT(*) FROM checklist_instances WHERE date = ?",
    [$today]
);
$today_done = (int)fetch_val(
    "SELECT COUNT(*) FROM checklist_instances WHERE date = ? AND status = 'done'",
    [$today]
);

// ========== قالب‌ها ==========
$templates = fetch_all(
    "SELECT * FROM checklist_templates 
     ORDER BY is_active DESC, sort_order, id"
);

// ========== چک‌لیست امروز ==========
$today_items = fetch_all(
    "SELECT ci.*, ct.title 
     FROM checklist_instances ci
     JOIN checklist_templates ct ON ct.id = ci.template_id
     WHERE ci.date = ?
     ORDER BY ci.status = 'done' ASC, ct.sort_order, ci.id",
    [$today]
);

// ========== چک‌لیست هفته (۷ روز اخیر) ==========
$week_start = date('Y-m-d', strtotime('-6 days'));
$week_items = fetch_all(
    "SELECT ci.*, ct.title, ci.date
     FROM checklist_instances ci
     JOIN checklist_templates ct ON ct.id = ci.template_id
     WHERE ci.date BETWEEN ? AND ?
     ORDER BY ci.date DESC, ct.sort_order",
    [$week_start, $today]
);

// ========== چک‌لیست ماه (۳۰ روز اخیر) ==========
$month_start = date('Y-m-d', strtotime('-29 days'));
$month_stats = fetch_one(
    "SELECT 
        SUM(status='done') AS done,
        SUM(status='partial') AS partial,
        SUM(status='not_done') AS not_done,
        SUM(status='pending') AS pending,
        COUNT(*) AS total
     FROM checklist_instances
     WHERE date BETWEEN ? AND ?",
    [$month_start, $today]
);

// روزهای هفته (شنبه=0 تا جمعه=6)
$week_days = [
    0 => 'شنبه',
    1 => 'یک‌شنبه',
    2 => 'دوشنبه',
    3 => 'سه‌شنبه',
    4 => 'چهارشنبه',
    5 => 'پنج‌شنبه',
    6 => 'جمعه',
];

// ========== رندر ==========
$page_title    = 'چک‌لیست';
$page_subtitle = 'مدیریت قالب‌ها و پیگیری روزانه';
$active_nav    = 'checklists';

$page_actions = '<button type="button" class="btn btn-primary" onclick="openTemplateModal()">'
    . icon('plus', 18) . ' قالب جدید</button>';

require __DIR__ . '/../includes/header.php';
?>

<!-- ========== کارت‌های آمار ========== -->
<div class="grid grid-3 mb-6">
    <?= stat_card(
        'clipboard',
        fa_num($today_done) . '/' . fa_num($today_total),
        'چک‌لیست امروز',
        'green'
    ) ?>
    <?= stat_card(
        'list',
        fa_num(count($templates)),
        'قالب‌های تعریف‌شده',
        'blue'
    ) ?>
    <?= stat_card(
        'trending-up',
        fa_num(pct((int)($month_stats['done'] ?? 0), (int)($month_stats['total'] ?? 0))) . '٪',
        'نرخ انجام (۳۰ روز)',
        'amber'
    ) ?>
</div>

<!-- ========== تب‌ها ========== -->
<?= tabs_start('checklists', [
    'today'     => 'امروز',
    'week'      => 'این هفته',
    'month'     => 'این ماه',
    'templates' => 'قالب‌ها',
], 'today') ?>

<!-- ==================== تب امروز ==================== -->
<div class="tab-panel active" data-tab-panel="today" data-tab-group="checklists">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title"><?= icon('clipboard', 20) ?> چک‌لیست امروز</div>
                <div class="card-subtitle"><?= e(jdate_fa($today, 'l j F Y')) ?></div>
            </div>
            <div style="font-size:20px;font-weight:700;color:var(--green-600);direction:ltr;">
                <?= fa_num(pct($today_done, $today_total)) ?>٪
            </div>
        </div>

        <?php if (empty($today_items)): ?>
            <?= empty_state(
                'inbox',
                'امروز چک‌لیستی نداری',
                'قالب بساز یا از تب «قالب‌ها» فعال کن.',
                '<button type="button" class="btn btn-primary" onclick="openTemplateModal()">'
                    . icon('plus', 18) . ' ساخت قالب</button>'
            ) ?>
        <?php else: ?>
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
        <?php endif; ?>
    </div>
</div>

<!-- ==================== تب هفته ==================== -->
<div class="tab-panel" data-tab-panel="week" data-tab-group="checklists">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><?= icon('calendar', 20) ?> ۷ روز اخیر</div>
        </div>

        <?php if (empty($week_items)): ?>
            <?= empty_state('calendar', 'داده‌ای برای این هفته نیست', 'کم‌کم که پیش بری اینجا پر می‌شه.') ?>
        <?php else: ?>
            <?php 
            $grouped = [];
            foreach ($week_items as $wi) $grouped[$wi['date']][] = $wi;
            foreach ($grouped as $date => $items): 
                $d_done = 0;
                foreach ($items as $x) if ($x['status'] === 'done') $d_done++;
                $d_total = count($items);
            ?>
                <div style="margin-bottom:20px;">
                    <div class="flex items-center justify-between mb-2" style="padding:8px 0;border-bottom:1px solid var(--border-2);">
                        <div style="font-weight:700;font-size:14px;">
                            <?= e(jdate_fa($date, 'l j F')) ?>
                        </div>
                        <span class="badge badge-<?= pct($d_done, $d_total) >= 100 ? 'green' : (pct($d_done, $d_total) >= 50 ? 'amber' : 'gray') ?>">
                            <?= fa_num($d_done) ?>/<?= fa_num($d_total) ?>
                        </span>
                    </div>
                    <?php foreach ($items as $it): ?>
                        <div class="checklist-item <?= e($it['status']) ?>" style="padding:8px 12px;margin-bottom:4px;">
                            <div class="checklist-title" style="font-size:13px;"><?= e($it['title']) ?></div>
                            <?php
                            $icons = ['done' => '✓', 'partial' => '◐', 'not_done' => '✕', 'pending' => '○'];
                            $colors = ['done' => 'green', 'partial' => 'amber', 'not_done' => 'red', 'pending' => 'gray'];
                            ?>
                            <span class="badge badge-<?= $colors[$it['status']] ?>" style="font-size:14px;width:24px;height:24px;padding:0;justify-content:center;">
                                <?= $icons[$it['status']] ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ==================== تب ماه ==================== -->
<div class="tab-panel" data-tab-panel="month" data-tab-group="checklists">
    <div class="grid grid-2">
        <div class="card">
            <div class="card-title mb-4"><?= icon('chart', 20) ?> توزیع وضعیت (۳۰ روز)</div>
            <?php 
            $mt = (int)($month_stats['total'] ?? 0);
            $md = (int)($month_stats['done'] ?? 0);
            $mp = (int)($month_stats['partial'] ?? 0);
            $mn = (int)($month_stats['not_done'] ?? 0);
            $mpend = (int)($month_stats['pending'] ?? 0);
            ?>
            <div style="display:flex;flex-direction:column;gap:14px;">
                <?php 
                $items = [
                    ['انجام شد', $md, $mt, 'green'],
                    ['نصفه موند', $mp, $mt, 'amber'],
                    ['انجام نشد', $mn, $mt, 'red'],
                    ['در انتظار', $mpend, $mt, 'gray'],
                ];
                foreach ($items as [$label, $cnt, $tot, $color]): 
                    $p = pct($cnt, $tot);
                ?>
                    <div>
                        <div class="flex items-center justify-between" style="margin-bottom:6px;">
                            <span style="font-size:13px;font-weight:600;"><?= $label ?></span>
                            <span style="font-size:12px;color:var(--text-2);"><?= fa_num($cnt) ?> (<?= fa_num($p) ?>٪)</span>
                        </div>
                        <?= progress_bar($p, $color, 'sm') ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-title mb-4"><?= icon('trending-up', 20) ?> خلاصه</div>
            <div class="grid" style="gap:12px;">
                <div style="display:flex;justify-content:space-between;padding:12px;background:var(--green-50);border-radius:12px;">
                    <span style="font-weight:600;font-size:13px;">میانگین نرخ انجام</span>
                    <span style="font-weight:700;color:var(--green-700);direction:ltr;"><?= fa_num(pct($md, $mt)) ?>٪</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:12px;background:var(--blue-50);border-radius:12px;">
                    <span style="font-weight:600;font-size:13px;">کل آیتم‌ها</span>
                    <span style="font-weight:700;color:var(--blue-600);"><?= fa_num($mt) ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:12px;background:var(--amber-50);border-radius:12px;">
                    <span style="font-weight:600;font-size:13px;">نصفه‌کاره‌ها</span>
                    <span style="font-weight:700;color:var(--amber-600);"><?= fa_num($mp) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== تب قالب‌ها ==================== -->
<div class="tab-panel" data-tab-panel="templates" data-tab-group="checklists">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title"><?= icon('list', 20) ?> قالب‌های چک‌لیست</div>
                <div class="card-subtitle"><?= fa_num(count($templates)) ?> قالب تعریف شده</div>
            </div>
            <button type="button" class="btn btn-primary btn-sm" onclick="openTemplateModal()">
                <?= icon('plus', 15) ?> جدید
            </button>
        </div>

        <?php if (empty($templates)): ?>
            <?= empty_state(
                'list',
                'هنوز قالبی نساختی',
                'اولین قالب رو بساز تا هر روز خودکار بیاد.',
                '<button type="button" class="btn btn-primary" onclick="openTemplateModal()">'
                    . icon('plus', 18) . ' ساخت قالب</button>'
            ) ?>
        <?php else: ?>
            <div id="templatesList">
                <?php foreach ($templates as $t): ?>
                    <div class="list-item" data-template-id="<?= (int)$t['id'] ?>">
                        <div class="list-item-content">
                            <div class="list-item-title">
                                <?= e($t['title']) ?>
                                <?php if (!$t['is_active']): ?>
                                    <span class="badge badge-gray" style="margin-right:8px;">غیرفعال</span>
                                <?php endif; ?>
                                <?php if ($t['is_routine']): ?>
                                    <span class="badge badge-green" style="margin-right:8px;">
                                        <?= icon('refresh', 10) ?> روتین
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if ($t['description']): ?>
                                <div class="list-item-desc"><?= e($t['description']) ?></div>
                            <?php endif; ?>
                            <div class="list-item-meta">
                                <span><?= icon('calendar', 14) ?> <?= period_label($t['type']) ?></span>
                                <?php if ($t['is_routine'] && $t['routine_days']): ?>
                                    <span>
                                        <?= icon('refresh', 14) ?>
                                        <?php 
                                        $days = explode(',', $t['routine_days']);
                                        $days_fa = array_map(fn($d) => $week_days[(int)$d] ?? '', $days);
                                        echo implode('، ', $days_fa);
                                        ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="list-item-actions">
                            <label class="checkbox" title="فعال/غیرفعال">
                                <input type="checkbox" 
                                       class="template-active-toggle" 
                                       data-id="<?= (int)$t['id'] ?>"
                                       <?= $t['is_active'] ? 'checked' : '' ?>>
                            </label>
                            <button type="button" class="icon-btn" 
                                    onclick="editTemplate(<?= htmlspecialchars(json_encode($t), ENT_QUOTES) ?>)"
                                    title="ویرایش">
                                <?= icon('edit', 16) ?>
                            </button>
                            <button type="button" class="icon-btn danger" 
                                    onclick="deleteTemplate(<?= (int)$t['id'] ?>, '<?= e(addslashes($t['title'])) ?>')"
                                    title="حذف">
                                <?= icon('trash', 16) ?>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ========== Modal قالب ========== -->
<?= modal_start('templateModal', 'قالب چک‌لیست جدید') ?>
<form id="templateForm" onsubmit="return false;">
    <input type="hidden" name="id" value="0">

    <div class="form-group">
        <label class="form-label">عنوان <span class="req">*</span></label>
        <input type="text" class="form-control" name="title" placeholder="مثلاً: ورزش صبحگاهی" required>
    </div>

    <div class="form-group">
        <label class="form-label">توضیحات</label>
        <textarea class="form-textarea" name="description" placeholder="اختیاری" style="min-height:60px;"></textarea>
    </div>

    <div class="form-group">
        <label class="form-label">نوع <span class="req">*</span></label>
        <select class="form-select" name="type">
            <option value="daily">روزانه</option>
            <option value="weekly">هفتگی</option>
            <option value="monthly">ماهانه</option>
        </select>
    </div>

    <div class="form-group">
        <label class="checkbox">
            <input type="checkbox" name="is_routine" id="isRoutineCheck" value="1">
            <span>روتین پرتکرار است (هر هفته تکرار می‌شود)</span>
        </label>
    </div>

    <div class="form-group" id="routineDaysGroup" style="display:none;">
        <label class="form-label">روزهای اجرا</label>
        <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <?php foreach ($week_days as $num => $name): ?>
                <label class="checkbox" style="background:var(--bg);padding:8px 12px;border-radius:8px;border:1.5px solid var(--border);">
                    <input type="checkbox" class="routine-day" value="<?= $num ?>">
                    <span style="font-size:13px;"><?= $name ?></span>
                </label>
            <?php endforeach; ?>
        </div>
        <div class="form-hint">اگه هیچ روزی انتخاب نکنی، هر روز اجرا می‌شه.</div>
    </div>
</form>
<?= modal_end(
    '<button type="button" class="btn btn-secondary" data-close-modal="templateModal">لغو</button>' .
    '<button type="button" class="btn btn-primary" id="saveTemplateBtn">' . icon('save', 18) . ' ذخیره</button>'
) ?>

<!-- ========== اسکریپت ========== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('templateModal');
    const form = document.getElementById('templateForm');
    const saveBtn = document.getElementById('saveTemplateBtn');
    const routineCheck = document.getElementById('isRoutineCheck');
    const routineDaysGroup = document.getElementById('routineDaysGroup');
    const titleEl = document.querySelector('#templateModal .modal-title');

    // ========== نمایش/مخفی روزها ==========
    routineCheck.addEventListener('change', function() {
        routineDaysGroup.style.display = this.checked ? 'block' : 'none';
    });

    // ========== باز کردن Modal ==========
    window.openTemplateModal = function() {
        form.reset();
        form.querySelector('[name=id]').value = '0';
        titleEl.textContent = 'قالب چک‌لیست جدید';
        routineDaysGroup.style.display = 'none';
        document.querySelectorAll('.routine-day').forEach(c => c.checked = false);
        GROW.openModal('templateModal');
        setTimeout(() => form.querySelector('[name=title]').focus(), 100);
    };

    // ========== ویرایش ==========
    window.editTemplate = function(t) {
        form.reset();
        titleEl.textContent = 'ویرایش قالب';
        form.querySelector('[name=id]').value = t.id;
        form.querySelector('[name=title]').value = t.title;
        form.querySelector('[name=description]').value = t.description || '';
        form.querySelector('[name=type]').value = t.type;
        routineCheck.checked = !!t.is_routine;
        routineDaysGroup.style.display = routineCheck.checked ? 'block' : 'none';

        document.querySelectorAll('.routine-day').forEach(c => c.checked = false);
        if (t.routine_days) {
            t.routine_days.split(',').forEach(d => {
                const c = document.querySelector(`.routine-day[value="${d}"]`);
                if (c) c.checked = true;
            });
        }
        GROW.openModal('templateModal');
    };

    // ========== ذخیره ==========
    saveBtn.addEventListener('click', async function() {
        const title = form.querySelector('[name=title]').value.trim();
        if (title.length < 2) {
            GROW.toast('عنوان حداقل ۲ کاراکتر.', 'warn');
            return;
        }

        const days = Array.from(document.querySelectorAll('.routine-day:checked')).map(c => c.value);

        const payload = {
            action: 'save',
            id: parseInt(form.querySelector('[name=id]').value, 10),
            title: title,
            description: form.querySelector('[name=description]').value.trim(),
            type: form.querySelector('[name=type]').value,
            is_routine: routineCheck.checked ? 1 : 0,
            routine_days: routineCheck.checked ? days : [],
        };

        saveBtn.disabled = true;
        saveBtn.innerHTML = 'در حال ذخیره...';

        try {
            const res = await GROW.ajax(GROW.CONFIG.APP_URL + 'actions/checklist_save.php', {
                body: JSON.stringify(payload)
            });

            if (!res.ok) {
                GROW.toast(res.error || 'خطا', 'error');
                return;
            }

            GROW.toast(res.message, 'success');
            GROW.closeModal('templateModal');
            setTimeout(() => location.reload(), 700);

        } catch (e) {
            GROW.toast('خطای شبکه', 'error');
        } finally {
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<?= icon('save', 18) ?> ذخیره';
        }
    });

    // ========== حذف ==========
    window.deleteTemplate = async function(id, title) {
        if (!confirm('قالب «' + title + '» حذف بشه؟ این کار قابل بازگشت نیست.')) return;

        try {
            const res = await GROW.ajax(GROW.CONFIG.APP_URL + 'actions/checklist_save.php', {
                body: JSON.stringify({ action: 'delete', id })
            });

            if (!res.ok) {
                GROW.toast(res.error || 'خطا', 'error');
                return;
            }

            const row = document.querySelector(`.list-item[data-template-id="${id}"]`);
            if (row) row.remove();
            GROW.toast('حذف شد.', 'success');

        } catch (e) {
            GROW.toast('خطای شبکه', 'error');
        }
    };

    // ========== فعال/غیرفعال ==========
    document.querySelectorAll('.template-active-toggle').forEach(chk => {
        chk.addEventListener('change', async function() {
            const id = parseInt(this.dataset.id, 10);
            const active = this.checked ? 1 : 0;

            try {
                const res = await GROW.ajax(GROW.CONFIG.APP_URL + 'actions/checklist_save.php', {
                    body: JSON.stringify({ action: 'toggle_active', id, active })
                });

                if (!res.ok) {
                    this.checked = !active;
                    GROW.toast(res.error || 'خطا', 'error');
                    return;
                }
                GROW.toast(res.message, 'info');
            } catch (e) {
                this.checked = !active;
                GROW.toast('خطای شبکه', 'error');
            }
        });
    });

    // ========== دکمه‌های وضعیت (تب امروز) ==========
    document.querySelectorAll('.status-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const instanceId = parseInt(this.dataset.instanceId, 10);
            const status = this.dataset.status;

            if (status === 'done' || status === 'pending') {
                await saveStatus(instanceId, status, '');
                return;
            }

            // partial / not_done → Modal
            window._reasonTarget = { instanceId, status };
            const mTitle = document.querySelector('#reasonModal .modal-title');
            if (mTitle) mTitle.textContent = status === 'partial' ? 'چرا نصفه موند؟' : 'چرا انجام نشد؟';
            document.getElementById('reasonInput').value = '';
            GROW.openModal('reasonModal');
        });
    });

    // ذخیره دلیل
    const saveReasonBtn = document.getElementById('saveReasonBtn');
    if (saveReasonBtn) {
        saveReasonBtn.addEventListener('click', async function() {
            const reason = document.getElementById('reasonInput').value.trim();
            if (reason.length < 2) {
                GROW.toast('دلیل حداقل ۲ کاراکتر.', 'warn');
                return;
            }
            if (window._reasonTarget) {
                await saveStatus(window._reasonTarget.instanceId, window._reasonTarget.status, reason);
                GROW.closeModal('reasonModal');
            }
        });
    }

    async function saveStatus(instanceId, status, reason) {
        try {
            const res = await GROW.ajax(GROW.CONFIG.APP_URL + 'actions/checklist_toggle.php', {
                body: JSON.stringify({ instance_id: instanceId, status, reason })
            });

            if (!res.ok) {
                GROW.toast(res.error || 'خطا', 'error');
                return;
            }

            const item = document.querySelector(`.checklist-item[data-id="${instanceId}"]`);
            if (item) {
                item.classList.remove('done', 'partial', 'not_done', 'pending');
                item.classList.add(status);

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

                const titleEl2 = item.querySelector('.checklist-title');
                const existingReason = titleEl2.querySelector('.checklist-reason');
                if (existingReason) existingReason.remove();
                if (reason) {
                    const div = document.createElement('div');
                    div.className = 'checklist-reason';
                    div.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4M12 8h.01"/></svg><span>' + reason + '</span>';
                    titleEl2.appendChild(div);
                }
            }

            const messages = {
                done: '✅ انجام شد!',
                partial: '🟡 نصفه ثبت شد.',
                not_done: '❌ ثبت شد.',
            };
            GROW.toast(messages[status] || 'ذخیره شد.', status === 'done' ? 'success' : status === 'partial' ? 'warn' : 'error');

        } catch (e) {
            GROW.toast('خطای شبکه', 'error');
        }
    }
});
</script>

<!-- ========== Modal دلیل ========== -->
<?= modal_start('reasonModal', 'دلیل رو وارد کن') ?>
    <div class="form-group">
        <label class="form-label">چرا؟ <span class="req">*</span></label>
        <textarea class="form-textarea" id="reasonInput" placeholder="مثلاً: وقت کم آوردم..."></textarea>
    </div>
<?= modal_end(
    '<button type="button" class="btn btn-secondary" data-close-modal="reasonModal">لغو</button>' .
    '<button type="button" class="btn btn-primary" id="saveReasonBtn">' . icon('save', 18) . ' ذخیره</button>'
) ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>