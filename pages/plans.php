<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/ui.php';

use GROW\Repositories\PlanRepository;

$repository = new PlanRepository(db());
$active_tab = in_array($_GET['type'] ?? '', ['daily', 'weekly', 'monthly'], true) ? $_GET['type'] : 'daily';

// واکشی داده‌ها
$daily_plans = $repository->findByType('daily');
$weekly_plans = $repository->findByType('weekly');
$monthly_plans = $repository->findByType('monthly');

// گروه‌بندی هفتگی
$weekly_by_day = [];
foreach ($weekly_plans as $plan) {
    $d = (int)($plan['day_of_week'] ?? 0);
    $weekly_by_day[$d][] = $plan;
}

// گروه‌بندی ماهانه
$monthly_by_week = [];
foreach ($monthly_plans as $plan) {
    $w = (int)($plan['week_of_month'] ?? 1);
    $monthly_by_week[$w][] = $plan;
}

// تنظیمات
$week_days = ['شنبه', 'یک‌شنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنج‌شنبه', 'جمعه'];
$today_weekday = (int) date('w');
$today_fa = ($today_weekday + 1) % 7;

$page_title    = 'برنامه‌ریزی';
$page_subtitle = 'برنامه‌ها رو مدیریت کن';
$active_nav    = 'plans';

require __DIR__ . '/../includes/header.php';

// تابع رندر کارت برنامه
function render_plan_card(array $p): string {
    $time_html = '';
    if (!empty($p['start_time'])) {
        $time_html = '<span style="font-size:12px;color:var(--text-3);font-family:monospace;margin-left:8px;">' 
            . fa_num(substr($p['start_time'], 0, 5)) 
            . (!empty($p['end_time']) ? ' - ' . fa_num(substr($p['end_time'], 0, 5)) : '') 
            . '</span>';
    }

    return '<div class="plan-item status-' . e($p['status']) . '" data-id="' . (int)$p['id'] . '">
        <div class="plan-item__content">
            <div class="plan-item__title">' . $time_html . e($p['title']) . '</div>
        </div>

        <div class="plan-item__actions">
            <button type="button" class="plan-action-btn" onclick="togglePlanStatus(' . (int)$p['id'] . ', \'' . e($p['status']) . '\', this)" title="تغییر وضعیت">
                ' . icon('refresh', 14) . '
            </button>
            <button type="button" class="plan-action-btn" onclick="openEditModal(' . htmlspecialchars(json_encode($p), ENT_QUOTES) . ')" title="ویرایش">
                ' . icon('edit', 14) . '
            </button>
            <button type="button" class="plan-action-btn danger" onclick="openDeleteModal(' . (int)$p['id'] . ')" title="حذف">
                ' . icon('trash', 14) . '
            </button>
        </div>
    </div>';
}
?>

<?= tabs_start('plans', ['daily' => 'روزانه', 'weekly' => 'هفتگی', 'monthly' => 'ماهانه'], $active_tab) ?>

<!-- ==================== تب روزانه ==================== -->
<div class="tab-panel <?= $active_tab === 'daily' ? 'active' : '' ?>" data-tab-panel="daily" data-tab-group="plans">
    <div class="card mb-4" style="padding:16px;">
        <div class="flex items-center gap-2 plan-add-form">
            <input type="text" id="newDailyTitle" class="form-control" placeholder="عنوان برنامه..." style="flex:1;min-width:200px;">
            
            <input type="hidden" id="newDailyStart" value="">
            <input type="hidden" id="newDailyEnd" value="">
            
            <button type="button" class="btn btn-secondary btn-sm time-pick-trigger" onclick="openTimePicker('quick')" style="min-width:130px; justify-content:space-between;">
                <span id="quickTimeText" class="text-muted">انتخاب زمان</span>
                <?= icon('clock', 14) ?>
            </button>
            
            <button type="button" class="btn btn-primary" onclick="addDailyPlan()">
                <?= icon('plus', 16) ?> افزودن
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><?= icon('clock', 20) ?> برنامه‌های روزانه</div>
        </div>
        <div id="dailyList" class="plan-list">
            <?php if (empty($daily_plans)): ?>
                <div class="empty" id="dailyEmpty">
                    <div class="empty-icon"><?= icon('inbox', 32) ?></div>
                    <div class="empty-title">برنامه‌ای برای امروز نداری</div>
                    <div class="empty-desc">از فرم بالا استفاده کن و اولین برنامه رو بساز.</div>
                </div>
            <?php else: ?>
                <?php foreach ($daily_plans as $p): ?>
                    <?= render_plan_card($p) ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ==================== تب هفتگی ==================== -->
<div class="tab-panel <?= $active_tab === 'weekly' ? 'active' : '' ?>" data-tab-panel="weekly" data-tab-group="plans">
    <div class="grid" style="gap:12px;">
        <?php foreach ($week_days as $i => $day): 
            $is_today = ($i === $today_fa);
            $plans = $weekly_by_day[$i] ?? [];
        ?>
            <div class="card <?= $is_today ? 'is-today-card' : '' ?>" style="padding:16px;">
                <div class="flex items-center justify-between mb-3" style="border-bottom:1px solid var(--border-2);padding-bottom:12px;">
                    <h3 style="font-size:15px;font-weight:700;color:var(--text);display:flex;align-items:center;gap:8px;">
                        <?= e($day) ?>
                        <?php if ($is_today): ?>
                            <span class="badge badge-green" style="font-size:10px;">امروز</span>
                        <?php endif; ?>
                    </h3>
                    <button type="button" class="btn btn-ghost btn-sm" onclick="openAddModal('weekly', <?= $i ?>)">
                        <?= icon('plus', 14) ?> جدید
                    </button>
                </div>

                <div class="plan-list" id="weeklyList-<?= $i ?>">
                    <?php if (empty($plans)): ?>
                        <p class="text-muted text-sm" style="padding:8px 0;font-style:italic;">برنامه‌ای برای این روز نیست.</p>
                    <?php else: ?>
                        <?php foreach ($plans as $p): ?>
                            <?= render_plan_card($p) ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- ==================== تب ماهانه ==================== -->
<div class="tab-panel <?= $active_tab === 'monthly' ? 'active' : '' ?>" data-tab-panel="monthly" data-tab-group="plans">
    <div class="grid grid-2" style="gap:16px;">
        <?php for ($w = 1; $w <= 4; $w++): 
            $plans = $monthly_by_week[$w] ?? [];
        ?>
            <div class="card" style="padding:16px;">
                <div class="flex items-center justify-between mb-3" style="border-bottom:1px solid var(--border-2);padding-bottom:12px;">
                    <h3 style="font-size:15px;font-weight:700;color:var(--text);">هفته <?= fa_num($w) ?></h3>
                    <button type="button" class="btn btn-ghost btn-sm" onclick="openAddModal('monthly', null, <?= $w ?>)">
                        <?= icon('plus', 14) ?> جدید
                    </button>
                </div>
                <div class="plan-list" id="monthlyList-<?= $w ?>">
                    <?php if (empty($plans)): ?>
                        <p class="text-muted text-sm" style="padding:8px 0;font-style:italic;">برنامه‌ای برای این هفته نیست.</p>
                    <?php else: ?>
                        <?php foreach ($plans as $p): ?>
                            <?= render_plan_card($p) ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endfor; ?>
    </div>
</div>

<!-- ========== Modal افزودن ========== -->
<?= modal_start('addPlanModal', 'افزودن برنامه') ?>
    <div id="modalTitleContainer" style="display:none;"></div>

<form id="addPlanForm" onsubmit="return false;">
    <input type="hidden" name="id" id="modalPlanId" value="0">
    <input type="hidden" name="type" id="modalPlanType" value="daily">
    <input type="hidden" name="day_of_week" id="modalDayOfWeek" value="">
    <input type="hidden" name="week_of_month" id="modalWeekOfMonth" value="">
    
    <input type="hidden" name="start_time" id="modalStartTime" value="">
    <input type="hidden" name="end_time" id="modalEndTime" value="">

    <div class="form-group">
        <label class="form-label">عنوان <span class="req">*</span></label>
        <input type="text" class="form-control" name="title" id="modalPlanTitle" placeholder="عنوان برنامه..." required>
    </div>

    <div class="form-group" id="timeFields" style="display:none;">
        <label class="form-label">زمان‌بندی (اختیاری)</label>
        <button type="button" class="btn btn-secondary" style="width:100%; justify-content:space-between;" onclick="openTimePicker('modal')">
            <span id="modalTimeText" class="text-muted">انتخاب زمان</span>
            <?= icon('clock', 16) ?>
        </button>
    </div>
</form>
<?= modal_end(
    '<button type="button" class="btn btn-secondary" data-close-modal="addPlanModal">لغو</button>' .
    '<button type="button" class="btn btn-primary" id="saveModalPlanBtn">' . icon('save', 18) . ' ذخیره</button>'
) ?>

<!-- ========== Modal حذف سفارشی ========== -->
<?= modal_start('deleteModal', 'حذف برنامه') ?>
    <p style="color:var(--text-2);font-size:15px;">آیا از حذف این برنامه مطمئن هستید؟ این عمل غیرقابل بازگشت است.</p>
<?= modal_end(
    '<button type="button" class="btn btn-secondary" data-close-modal="deleteModal">لغو</button>' .
    '<button type="button" class="btn btn-danger" id="confirmDeleteBtn">حذف کن</button>'
) ?>

<!-- ========== Modal Time Picker سفارشی (اینجا قرار گرفت تا از overflow جلوگیری شود) ========== -->
<div class="modal-backdrop" id="timePickerModal">
    <div class="modal" style="max-width:420px;">
        <div class="modal-header">
            <h3 class="modal-title">انتخاب زمان</h3>
            <button type="button" class="modal-close" data-close-modal="timePickerModal"><?= icon('x', 18) ?></button>
        </div>
        <div class="modal-body">
            <div class="time-picker-container">
                <!-- ساعت شروع -->
                <div class="time-column">
                    <div class="time-label">از ساعت</div>
                    <div class="time-wheel">
                        <button type="button" class="time-btn" onclick="changeTime('start', 'h', 1)">▲</button>
                        <input type="text" inputmode="numeric" maxlength="2" class="time-val" id="startH" value="08" oninput="manualTimeInput('start', 'h', this)" onblur="fixTimeInput('start', 'h', this)">
                        <button type="button" class="time-btn" onclick="changeTime('start', 'h', -1)">▼</button>
                    </div>
                    <div class="time-colon">:</div>
                    <div class="time-wheel">
                        <button type="button" class="time-btn" onclick="changeTime('start', 'm', 5)">▲</button>
                        <input type="text" inputmode="numeric" maxlength="2" class="time-val" id="startM" value="00" oninput="manualTimeInput('start', 'm', this)" onblur="fixTimeInput('start', 'm', this)">
                        <button type="button" class="time-btn" onclick="changeTime('start', 'm', -5)">▼</button>
                    </div>
                </div>
                
                <!-- ساعت پایان -->
                <div class="time-column">
                    <div class="time-label">تا ساعت</div>
                    <div class="time-wheel">
                        <button type="button" class="time-btn" onclick="changeTime('end', 'h', 1)">▲</button>
                        <input type="text" inputmode="numeric" maxlength="2" class="time-val" id="endH" value="09" oninput="manualTimeInput('end', 'h', this)" onblur="fixTimeInput('end', 'h', this)">
                        <button type="button" class="time-btn" onclick="changeTime('end', 'h', -1)">▼</button>
                    </div>
                    <div class="time-colon">:</div>
                    <div class="time-wheel">
                        <button type="button" class="time-btn" onclick="changeTime('end', 'm', 5)">▲</button>
                        <input type="text" inputmode="numeric" maxlength="2" class="time-val" id="endM" value="00" oninput="manualTimeInput('end', 'm', this)" onblur="fixTimeInput('end', 'm', this)">
                        <button type="button" class="time-btn" onclick="changeTime('end', 'm', -5)">▼</button>
                    </div>
                </div>
            </div>
            <div id="timeError" style="color:var(--red-500);font-size:13px;text-align:center;margin-top:16px;display:none;">ساعت شروع باید قبل از پایان باشد.</div>
        </div>
        <div class="modal-footer" style="display:flex; gap:8px;">
            <button type="button" class="btn btn-secondary" style="flex:1;" onclick="GROW.closeModal('timePickerModal')">لغو</button>
            <button type="button" class="btn btn-primary" style="flex:1;" id="applyTimeBtn">تایید زمان</button>
        </div>
    </div>
</div>

<style>
/* استایل‌های اختصاصی این صفحه */
.is-today-card { border-color: var(--green-500) !important; background: rgba(16, 185, 129, 0.03); }
.plan-list { display: flex; flex-direction: column; gap: 6px; }
.plan-item {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 10px 14px; border-radius: 10px; background: var(--card);
    border: 1px solid var(--border-2); transition: all 0.2s;
}
.plan-item:hover { border-color: var(--border); box-shadow: var(--shadow-xs); }
.plan-item__content { display: flex; align-items: center; gap: 12px; flex: 1; min-width: 0; }
.plan-item__title { font-size: 14px; font-weight: 600; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.plan-item__actions { display: flex; gap: 4px; opacity: 0; transition: opacity 0.2s; }
.plan-item:hover .plan-item__actions { opacity: 1; }
.plan-action-btn { width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: var(--text-3); background: var(--bg); transition: all 0.2s; }
.plan-action-btn:hover { background: var(--border); color: var(--text); }
.plan-action-btn.danger:hover { background: var(--red-50); color: var(--red-600); }

/* رنگ‌بندی وضعیت */
.plan-item.status-done { opacity: 0.7; background: var(--green-50); border-color: var(--green-200); }
.plan-item.status-done .plan-item__title { text-decoration: line-through; color: var(--green-700); }
.plan-item.status-in_progress { background: var(--blue-50); border-color: #BFDBFE; }
.plan-item.status-failed { background: var(--red-50); border-color: #FECACA; }
.plan-item.status-canceled { opacity: 0.5; background: var(--border-2); text-decoration: line-through; }

/* استایل Time Picker */
.time-picker-container {
    display: flex; justify-content: center; gap: 24px; direction: ltr;
    padding: 10px 0;
}
.time-column {
    display: flex; align-items: center; gap: 8px;
    position: relative; padding-top: 20px;
}
.time-label {
    position: absolute; top: -24px; left: 50%; transform: translateX(-50%);
    font-size: 12px; color: var(--text-2); white-space: nowrap;
}
.time-wheel {
    display: flex; flex-direction: column; align-items: center;
    background: var(--bg); border: 1.5px solid var(--border);
    border-radius: var(--r-md); padding: 4px; width: 64px;
}
.time-btn {
    width: 100%; padding: 8px 0; color: var(--text-3); font-size: 10px;
    transition: background 0.2s;
}
.time-btn:hover { background: var(--border-2); color: var(--text); border-radius: var(--r-sm); }

/* ورودی تایپ ساعت */
.time-val {
    font-size: 28px; font-weight: 800; font-family: monospace;
    color: var(--green-600); padding: 4px 0;
    width: 100%; text-align: center;
    border: none; background: transparent; outline: none;
    transition: all 0.2s; cursor: text;
    appearance: none; -moz-appearance: textfield;
}
.time-val:focus {
    color: var(--green-500);
    background: var(--green-50);
    border-radius: var(--r-sm);
}
.time-val::-webkit-outer-spin-button,
.time-val::-webkit-inner-spin-button {
    -webkit-appearance: none; margin: 0;
}
.time-colon { font-size: 24px; font-weight: 700; color: var(--text-3); }

/* =========================================================
   📱 ریسپانسیو برای این صفحه
   ========================================================= */
@media (max-width: 768px) {
    .plan-add-form {
        flex-direction: column !important;
        align-items: stretch;
        gap: 8px;
    }
    .plan-add-form input,
    .plan-add-form button,
    .plan-add-form .time-pick-trigger {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
    }
    .plan-add-form .time-pick-trigger {
        justify-content: center !important;
        gap: 8px;
    }

    /* روی موبایل دکمه‌های عملیات همیشه نمایش داده بشن */
    .plan-item__actions {
        opacity: 1;
    }

    .time-picker-container {
        gap: 10px !important;
    }
    .time-wheel {
        width: 56px !important;
    }
    .time-val {
        font-size: 24px !important;
    }
    
    /* جلوگیری از بیرون‌زدگی */
    .modal-backdrop { width: 100vw !important; max-width: 100vw !important; }
    .modal { max-width: calc(100vw - 24px) !important; }
    
    /* جدول‌ها و محتوا در موبایل */
    .content, .main { overflow-x: hidden !important; }
}
</style>

<script>
// گرفتن رفرنس به عنوان Modal
const modalTitleEl = document.querySelector('#addPlanModal .modal-title');

document.addEventListener('DOMContentLoaded', function () {
    const API_URL = '<?= APP_URL ?>actions/plan_save.php';
    const STATUSES = ['pending', 'in_progress', 'done', 'failed', 'canceled'];

    // اتصال دکمه تایید زمان
    document.getElementById('applyTimeBtn').addEventListener('click', function() {
        applyTimePicker();
    });

    // ========== Time Picker State ==========
    let pickerState = { startH: 6, startM: 0, endH: 7, endM: 0 };
    let pickerTarget = ''; // 'quick' or 'modal'

    window.openTimePicker = function (target) {
        pickerTarget = target;
        
        let currentStart = '';
        let currentEnd = '';
        
        if (target === 'quick') {
            currentStart = document.getElementById('newDailyStart')?.value || '';
            currentEnd = document.getElementById('newDailyEnd')?.value || '';
        } else if (target === 'modal') {
            currentStart = document.getElementById('modalStartTime')?.value || '';
            currentEnd = document.getElementById('modalEndTime')?.value || '';
        }

        // اگه زمان قبلی وجود داشت، پارس کن؛ وگرنه پیش‌فرض ۶ تا ۷
        if (currentStart && currentStart.includes(':')) {
            const [sh, sm] = currentStart.split(':');
            pickerState.startH = parseInt(sh, 10) || 0;
            pickerState.startM = parseInt(sm, 10) || 0;
        } else {
            pickerState.startH = 6;
            pickerState.startM = 0;
        }

        if (currentEnd && currentEnd.includes(':')) {
            const [eh, em] = currentEnd.split(':');
            pickerState.endH = parseInt(eh, 10) || 0;
            pickerState.endM = parseInt(em, 10) || 0;
        } else {
            pickerState.endH = 7;
            pickerState.endM = 0;
        }

        updateTimeUI();
        document.getElementById('timeError').style.display = 'none';
        GROW.openModal('timePickerModal');
    };

    window.changeTime = function (which, part, delta) {
        if (part === 'h') {
            if (which === 'start') pickerState.startH = (pickerState.startH + delta + 24) % 24;
            else pickerState.endH = (pickerState.endH + delta + 24) % 24;
        } else {
            if (which === 'start') pickerState.startM = (pickerState.startM + delta + 60) % 60;
            else pickerState.endM = (pickerState.endM + delta + 60) % 60;
        }
        updateTimeUI();
    };

    function updateTimeUI() {
        const pad = (n) => String(n).padStart(2, '0');
        document.getElementById('startH').value = pad(pickerState.startH);
        document.getElementById('startM').value = pad(pickerState.startM);
        document.getElementById('endH').value = pad(pickerState.endH);
        document.getElementById('endM').value = pad(pickerState.endM);
        
        validatePicker();
    }

    // ========== تایپ دستی در زمان‌سنج ==========
    window.manualTimeInput = function (which, part, inputEl) {
        let val = inputEl.value.replace(/[^0-9]/g, '');
        inputEl.value = val;
        if (val === '') return;

        let num = parseInt(val, 10);

        if (part === 'h') {
            if (num > 23) { num = 23; inputEl.value = '23'; }
        } else {
            if (num > 59) { num = 59; inputEl.value = '59'; }
        }

        if (which === 'start' && part === 'h') pickerState.startH = num;
        if (which === 'start' && part === 'm') pickerState.startM = num;
        if (which === 'end' && part === 'h') pickerState.endH = num;
        if (which === 'end' && part === 'm') pickerState.endM = num;

        validatePicker();
    };

    window.fixTimeInput = function (which, part, inputEl) {
        let val = inputEl.value.replace(/[^0-9]/g, '');
        let num = parseInt(val, 10);
        if (isNaN(num)) num = 0;

        if (part === 'h' && num > 23) num = 23;
        if (part === 'm' && num > 59) num = 59;

        inputEl.value = String(num).padStart(2, '0');
        
        if (which === 'start' && part === 'h') pickerState.startH = num;
        if (which === 'start' && part === 'm') pickerState.startM = num;
        if (which === 'end' && part === 'h') pickerState.endH = num;
        if (which === 'end' && part === 'm') pickerState.endM = num;

        validatePicker();
    };

    function validatePicker() {
        const startStr = String(pickerState.startH).padStart(2, '0') + ':' + String(pickerState.startM).padStart(2, '0');
        const endStr = String(pickerState.endH).padStart(2, '0') + ':' + String(pickerState.endM).padStart(2, '0');
        document.getElementById('timeError').style.display = startStr >= endStr ? 'block' : 'none';
    }


    // وصل کردن دکمه تایید زمان
    document.getElementById('applyTimeBtn').addEventListener('click', function() {
        applyTimePicker();
    });

    window.applyTimePicker = function () {
        const pad = (n) => String(n).padStart(2, '0');
        const startStr = pad(pickerState.startH) + ':' + pad(pickerState.startM);
        const endStr = pad(pickerState.endH) + ':' + pad(pickerState.endM);
        
        // بررسی اینکه ساعت شروع قبل از پایان باشه
        if (startStr >= endStr) {
            document.getElementById('timeError').style.display = 'block';
            return;
        }
        
        const displayStr = startStr + ' - ' + endStr;
        
        if (pickerTarget === 'quick') {
            const startInput = document.getElementById('newDailyStart');
            const endInput = document.getElementById('newDailyEnd');
            if (startInput) startInput.value = startStr;
            if (endInput) endInput.value = endStr;
            
            const txt = document.getElementById('quickTimeText');
            if (txt) {
                txt.textContent = displayStr;
                txt.classList.remove('text-muted');
                txt.style.color = 'var(--text)';
            }
        } else if (pickerTarget === 'modal') {
            const startInput = document.getElementById('modalStartTime');
            const endInput = document.getElementById('modalEndTime');
            if (startInput) startInput.value = startStr;
            if (endInput) endInput.value = endStr;
            
            const txt = document.getElementById('modalTimeText');
            if (txt) {
                txt.textContent = displayStr;
                txt.classList.remove('text-muted');
                txt.style.color = 'var(--text)';
            }
        }
        
        // بستن Modal
        GROW.closeModal('timePickerModal');
    };

    // ========== افزودن سریع روزانه ==========
    window.addDailyPlan = async function () {
        const title = document.getElementById('newDailyTitle').value.trim();
        if (title.length < 2) { GROW.toast('عنوان حداقل ۲ کاراکتر', 'warn'); return; }

        const payload = {
            action: 'save',
            title: title,
            type: 'daily',
            status: 'pending',
            start_time: document.getElementById('newDailyStart').value || null,
            end_time: document.getElementById('newDailyEnd').value || null,
        };

        try {
            const res = await GROW.ajax(API_URL, { body: JSON.stringify(payload) });
            if (res.ok) {
                GROW.toast('اضافه شد.', 'success');
                setTimeout(() => location.reload(), 300);
            } else { GROW.toast(res.error, 'error'); }
        } catch (e) { GROW.toast('خطای شبکه', 'error'); }
    };

    // ========== باز کردن Modal افزودن ==========
        window.openAddModal = function (type, day, week) {
        document.getElementById('modalPlanId').value = '0'; 
        document.getElementById('modalPlanType').value = type;
        document.getElementById('modalDayOfWeek').value = day !== undefined && day !== null ? day : '';
        document.getElementById('modalWeekOfMonth').value = week !== undefined && week !== null ? week : '';
        document.getElementById('modalPlanTitle').value = '';
        
        // ریست کردن زمان
        document.getElementById('modalStartTime').value = '';
        document.getElementById('modalEndTime').value = '';
        const mtxt = document.getElementById('modalTimeText');
        mtxt.textContent = 'انتخاب زمان';
        mtxt.classList.add('text-muted');
        mtxt.style.color = '';
        
        document.getElementById('timeFields').style.display = type === 'daily' ? 'block' : 'none';
        
        const titleEl = document.querySelector('#addPlanModal .modal-title');
        if (titleEl) titleEl.textContent = 'افزودن برنامه جدید';
        
        GROW.openModal('addPlanModal');
        setTimeout(() => document.getElementById('modalPlanTitle').focus(), 100);
    };

    // ========== باز کردن Modal برای ویرایش ==========
    window.openEditModal = function (plan) {
        // تنظیم ID برای ویرایش
        document.getElementById('modalPlanId').value = plan.id;
        
        // تنظیم نوع و فیلدهای مربوطه
        document.getElementById('modalPlanType').value = plan.type;
        document.getElementById('modalDayOfWeek').value = plan.day_of_week !== null ? plan.day_of_week : '';
        document.getElementById('modalWeekOfMonth').value = plan.week_of_month !== null ? plan.week_of_month : '';
        
        // تنظیم عنوان
        document.getElementById('modalPlanTitle').value = plan.title;
        
        // تنظیم زمان‌ها
        document.getElementById('modalStartTime').value = plan.start_time || '';
        document.getElementById('modalEndTime').value = plan.end_time || '';
        
        const mtxt = document.getElementById('modalTimeText');
        if (plan.start_time) {
            const start = plan.start_time.substring(0, 5);
            const end = plan.end_time ? plan.end_time.substring(0, 5) : '';
            mtxt.textContent = start + (end ? ' - ' + end : '');
            mtxt.classList.remove('text-muted');
            mtxt.style.color = 'var(--text)';
        } else {
            mtxt.textContent = 'انتخاب زمان';
            mtxt.classList.add('text-muted');
            mtxt.style.color = '';
        }
        
        // فقط برای برنامه‌های روزانه زمان نشون بده
        document.getElementById('timeFields').style.display = plan.type === 'daily' ? 'block' : 'none';
        
        // تغییر عنوان Modal
        const titleEl = document.querySelector('#addPlanModal .modal-title');
        if (titleEl) titleEl.textContent = 'ویرایش برنامه';
        
        // باز کردن Modal
        GROW.openModal('addPlanModal');
        setTimeout(() => document.getElementById('modalPlanTitle').focus(), 100);
    };

    // ========== ذخیره از Modal ==========
    document.getElementById('saveModalPlanBtn').addEventListener('click', async function () {
        const title = document.getElementById('modalPlanTitle').value.trim();
        if (title.length < 2) { GROW.toast('عنوان حداقل ۲ کاراکتر', 'warn'); return; }

        // گرفتن ID (0 یعنی جدید، بیشتر از 0 یعنی ویرایش)
        const planId = parseInt(document.getElementById('modalPlanId').value, 10) || 0;
        const type = document.getElementById('modalPlanType').value;
        
        const payload = {
            action: 'save',
            id: planId,
            title: title,
            type: type,
            status: 'pending',
            day_of_week: document.getElementById('modalDayOfWeek').value || null,
            week_of_month: document.getElementById('modalWeekOfMonth').value || null,
            start_time: document.getElementById('modalStartTime').value || null,
            end_time: document.getElementById('modalEndTime').value || null,
        };

        this.disabled = true;
        try {
            const res = await GROW.ajax(API_URL, { body: JSON.stringify(payload) });
            if (res.ok) {
                GROW.toast(planId > 0 ? 'برنامه ویرایش شد.' : 'برنامه اضافه شد.', 'success');
                GROW.closeModal('addPlanModal');
                setTimeout(() => location.reload(), 300);
            } else { 
                GROW.toast(res.error, 'error'); 
            }
        } catch (e) { 
            GROW.toast('خطای شبکه', 'error'); 
        } finally { 
            this.disabled = false; 
        }
    });

    // ========== تغییر وضعیت ==========
    window.togglePlanStatus = async function (id, current, btn) {
        const labels = { 
            pending: 'در انتظار', 
            in_progress: 'در حال انجام', 
            done: 'انجام شد', 
            failed: 'شکست', 
            canceled: 'لغو شد' 
        };

        const currentIdx = STATUSES.indexOf(current);
        const next = STATUSES[(currentIdx + 1) % STATUSES.length];

        try {
            const res = await GROW.ajax(API_URL, { 
                body: JSON.stringify({ action: 'change_status', id: id, status: next }) 
            });
            
            if (res.ok) {
                const card = btn.closest('.plan-item');
                card.className = 'plan-item status-' + next;
                btn.onclick = () => togglePlanStatus(id, next, btn);
                GROW.toast('وضعیت: ' + labels[next], 'info');
            } else { 
                GROW.toast(res.error || 'خطا', 'error'); 
            }
        } catch (e) { 
            GROW.toast('خطای شبکه', 'error'); 
        }
    };

    // ========== حذف با Modal سفارشی ==========
    window.openDeleteModal = function (id) {
        document.getElementById('confirmDeleteBtn').onclick = async function() {
            GROW.closeModal('deleteModal');
            this.disabled = true;
            try {
                const res = await GROW.ajax(API_URL, { body: JSON.stringify({ action: 'delete', id }) });
                if (res.ok) {
                    document.querySelector(`.plan-item[data-id="${id}"]`)?.remove();
                    GROW.toast('حذف شد.', 'success');
                } else { GROW.toast(res.error, 'error'); }
            } catch (e) { GROW.toast('خطای شبکه', 'error'); }
            finally { this.disabled = false; }
        };
        GROW.openModal('deleteModal');
    };
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>