<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/ui.php';

// ========== واکشی داده‌ها ==========
$profile = get_profile();
$interests = fetch_all("SELECT * FROM user_interests WHERE is_active = 1 ORDER BY category");

// دسته‌بندی‌های پیش‌فرض
$default_categories = [
    'ورزش' => 'ورزش و تندرستی',
    'مطالعه' => 'مطالعه و یادگیری',
    'مهارت فنی' => 'مهارت‌های فنی',
    'مالی' => 'مالی و سرمایه‌گذاری',
    'روابط' => 'روابط و خانواده',
    'سلامت روان' => 'سلامت روان',
    'خلاقیت' => 'خلاقیت و هنر',
    'زبان' => 'زبان‌های خارجی',
];

// ========== تنظیمات صفحه ==========
$page_title    = 'برنامه پیشنهادی';
$page_subtitle = 'بر اساس علایقت، برنامه هفتگی بساز';
$active_nav    = 'suggestions';

require __DIR__ . '/../includes/header.php';
?>

<!-- ========== فرم علایق ========== -->
<div class="card mb-6">
    <div class="card-header">
        <div>
            <div class="card-title"><?= icon('sparkles', 20) ?> علایق و اهدافت</div>
            <div class="card-subtitle">به AI بگو چی دوست داری تا برات برنامه بسازه</div>
        </div>
    </div>

    <form id="interestsForm">
        <!-- هدف اصلی -->
        <div class="form-group">
            <label class="form-label">هدف کلی (اختیاری)</label>
            <textarea class="form-textarea" name="main_goal" placeholder="مثلاً: می‌خوام ورزش رو شروع کنم و بیشتر مطالعه کنم" style="min-height:60px;"><?= e($profile['main_goal']) ?></textarea>
        </div>

        <!-- ساعت آزاد -->
        <div class="form-group">
            <label class="form-label">ساعت آزاد در هفته</label>
            <input type="number" class="form-control" name="free_hours" min="1" max="168" value="<?= (int) $profile['free_hours_per_week'] ?>" style="max-width:200px;">
            <div class="form-hint">چند ساعت در هفته می‌تونی برای توسعه فردی وقت بذاری؟</div>
        </div>

        <!-- علایق -->
        <div class="form-group">
            <label class="form-label">حوزه‌های علاقه <span class="req">*</span></label>
            <div id="interestsContainer" style="display:grid;grid-template-columns:repeat(auto-fill, minmax(240px, 1fr));gap:10px;">
                <?php 
                $existing_by_cat = [];
                foreach ($interests as $int) {
                    $existing_by_cat[$int['category']] = $int;
                }
                
                foreach ($default_categories as $key => $label):
                    $is_active = isset($existing_by_cat[$key]);
                    $level = $existing_by_cat[$key]['level'] ?? 'beginner';
                ?>
                    <div class="interest-item" style="background:var(--bg);border:1.5px solid var(--border);border-radius:12px;padding:12px;transition:all 0.2s;">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" class="interest-check" value="<?= e($key) ?>" <?= $is_active ? 'checked' : '' ?>>
                            <span style="font-weight:600;font-size:14px;"><?= e($label) ?></span>
                        </label>
                        
                        <div class="level-selector" style="margin-top:8px;display:<?= $is_active ? 'flex' : 'none' ?>;gap:4px;">
                            <?php 
                            $levels = ['beginner' => 'مبتدی', 'intermediate' => 'متوسط', 'advanced' => 'پیشرفته'];
                            foreach ($levels as $val => $lbl):
                            ?>
                                <label style="flex:1;text-align:center;padding:4px;border-radius:6px;font-size:11px;cursor:pointer;background:<?= $level === $val ? 'var(--green-500)' : 'var(--card)' ?>;color:<?= $level === $val ? '#fff' : 'var(--text-2)' ?>;transition:all 0.2s;" class="level-label">
                                    <input type="radio" name="level_<?= e($key) ?>" value="<?= $val ?>" <?= $level === $val ? 'checked' : '' ?> style="display:none;">
                                    <?= $lbl ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="form-hint">حداقل یک حوزه رو انتخاب کن.</div>
        </div>

        <!-- دکمه‌ها -->
        <div class="flex gap-3" style="flex-wrap:wrap;">
            <button type="button" class="btn btn-primary" id="saveInterestsBtn">
                <?= icon('save', 18) ?> ذخیره علایق
            </button>
            <button type="button" class="btn btn-secondary" id="generateBtn">
                <?= icon('sparkles', 18) ?> برنامه من رو بساز
            </button>
        </div>
    </form>
</div>

<!-- ========== نمایش پیشنهاد ========== -->
<div id="suggestionArea"></div>

<!-- ========== اسکریپت ========== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const API_URL = '<?= APP_URL ?>actions/suggest_ai.php';
    const SAVE_INTERESTS_URL = '<?= APP_URL ?>actions/save_interests.php';
    
    // ========== مدیریت UI علایق ==========
    document.querySelectorAll('.interest-check').forEach(chk => {
        chk.addEventListener('change', function () {
            const levelSelector = this.closest('.interest-item').querySelector('.level-selector');
            levelSelector.style.display = this.checked ? 'flex' : 'none';
        });
    });

    // کلیک روی level-label
    document.querySelectorAll('.level-label').forEach(label => {
        label.addEventListener('click', function () {
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            
            // آپدیت UI همه radio های این گروه
            const group = this.parentElement;
            group.querySelectorAll('.level-label').forEach(l => {
                l.style.background = 'var(--card)';
                l.style.color = 'var(--text-2)';
            });
            this.style.background = 'var(--green-500)';
            this.style.color = '#fff';
        });
    });

    // ========== ذخیره علایق ==========
    document.getElementById('saveInterestsBtn').addEventListener('click', async function () {
        const interests = [];
        document.querySelectorAll('.interest-check:checked').forEach(chk => {
            const cat = chk.value;
            const level = document.querySelector(`input[name="level_${cat}"]:checked`)?.value || 'beginner';
            interests.push({ category: cat, level: level });
        });

        if (interests.length === 0) {
            GROW.toast('حداقل یک حوزه انتخاب کن.', 'warn');
            return;
        }

        const payload = {
            action: 'save_interests',
            interests: interests,
            main_goal: document.querySelector('textarea[name=main_goal]').value.trim(),
            free_hours: parseInt(document.querySelector('input[name=free_hours]').value, 10) || 5,
        };

        this.disabled = true;
        try {
            const res = await GROW.ajax(SAVE_INTERESTS_URL, {
                body: JSON.stringify(payload)
            });

            if (!res.ok) {
                GROW.toast(res.error || 'خطا', 'error');
                return;
            }

            GROW.toast('علایق ذخیره شد.', 'success');
        } catch (e) {
            GROW.toast('خطای شبکه', 'error');
        } finally {
            this.disabled = false;
        }
    });

    // ========== تولید پیشنهاد ==========
    document.getElementById('generateBtn').addEventListener('click', async function () {
        const interests = [];
        document.querySelectorAll('.interest-check:checked').forEach(chk => {
            const cat = chk.value;
            const level = document.querySelector(`input[name="level_${cat}"]:checked`)?.value || 'beginner';
            interests.push({ category: cat, level: level });
        });

        if (interests.length === 0) {
            GROW.toast('اول علایقت رو انتخاب کن.', 'warn');
            return;
        }

        const area = document.getElementById('suggestionArea');
        area.innerHTML = `
            <div class="card">
                <div style="text-align:center;padding:40px;">
                    <div style="font-size:48px;animation:pulse 1.5s infinite;">🤖</div>
                    <h3 style="margin-top:16px;font-size:18px;">دارم برات برنامه می‌سازم...</h3>
                    <p class="text-muted text-sm" style="margin-top:8px;">چند ثانیه صبر کن</p>
                </div>
            </div>
            <style>@keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }</style>
        `;

        this.disabled = true;

        try {
            const res = await GROW.ajax(API_URL, {
                body: JSON.stringify({ action: 'generate' })
            });

            if (!res.ok) {
                GROW.toast(res.error || 'خطا', 'error');
                area.innerHTML = '';
                return;
            }

            renderSuggestion(res.suggestion);

        } catch (e) {
            GROW.toast('خطای شبکه', 'error');
            area.innerHTML = '';
        } finally {
            this.disabled = false;
        }
    });

    // ========== نمایش پیشنهاد ==========
    function renderSuggestion(s) {
        const area = document.getElementById('suggestionArea');
        
        let daysHtml = '';
        (s.weekly_plan || []).forEach((day, idx) => {
            const isFriday = day.day === 'جمعه';
            daysHtml += `
                <div class="card" style="padding:16px;${isFriday ? 'background:var(--green-50);' : ''}">
                    <div style="font-weight:700;font-size:15px;margin-bottom:12px;display:flex;align-items:center;gap:8px;">
                        ${isFriday ? '🎉' : '📅'} ${day.day}
                    </div>
                    ${(day.activities || []).map(a => `
                        <div style="background:var(--card);border:1px solid var(--border-2);border-radius:8px;padding:10px;margin-bottom:8px;">
                            <div style="font-weight:600;font-size:13px;margin-bottom:4px;">${escapeHtml(a.title)}</div>
                            <div style="display:flex;gap:12px;font-size:11px;color:var(--text-2);">
                                <span>⏱️ ${escapeHtml(a.duration)}</span>
                                <span>🏷️ ${escapeHtml(a.type)}</span>
                            </div>
                        </div>
                    `).join('') || '<p class="text-muted text-xs">استراحت</p>'}
                </div>
            `;
        });

        let goalsHtml = (s.suggested_goals || []).map(g => `
            <li style="margin-bottom:6px;">${escapeHtml(g)}</li>
        `).join('');

        let tipsHtml = (s.tips || []).map(t => `
            <li style="margin-bottom:6px;">${escapeHtml(t)}</li>
        `).join('');

        const html = `
            <div class="card mb-6" style="background:linear-gradient(135deg, var(--green-500), var(--green-700));color:#fff;border:none;">
                <div style="font-size:24px;font-weight:700;margin-bottom:8px;">✨ ${escapeHtml(s.title || 'برنامه پیشنهادی')}</div>
                <p style="opacity:0.95;line-height:1.8;">${escapeHtml(s.summary || '')}</p>
            </div>

            <div class="card mb-6">
                <div class="card-header">
                    <div class="card-title">📅 برنامه‌ی هفتگی</div>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="applyToPlans()">
                        ${getIcon('plus')} افزودن به برنامه‌ریزی
                    </button>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(260px, 1fr));gap:12px;">
                    ${daysHtml}
                </div>
            </div>

            <div class="grid grid-2 mb-6">
                <div class="card">
                    <div class="card-title mb-4">🎯 اهداف پیشنهادی</div>
                    <ul style="padding-right:20px;line-height:1.8;font-size:14px;">${goalsHtml || '<li class="text-muted">—</li>'}</ul>
                </div>
                <div class="card">
                    <div class="card-title mb-4">💡 نکات مهم</div>
                    <ul style="padding-right:20px;line-height:1.8;font-size:14px;">${tipsHtml || '<li class="text-muted">—</li>'}</ul>
                </div>
            </div>

            <div class="flex gap-3" style="flex-wrap:wrap;">
                <button type="button" class="btn btn-primary" onclick="applyToChecklists()">
                    ${getIcon('check-circle')} افزودن فعالیت‌ها به چک‌لیست
                </button>
                <button type="button" class="btn btn-secondary" onclick="saveSuggestion()">
                    ${getIcon('save')} ذخیره برنامه
                </button>
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('generateBtn').click()">
                    ${getIcon('refresh')} ساخت برنامه جدید
                </button>
            </div>
        `;

        area.innerHTML = html;
        window._lastSuggestion = s;
    }

    // ========== افزودن به برنامه‌ریزی ==========
    window.applyToPlans = async function () {
        if (!window._lastSuggestion) return;
        
        const weeklyPlan = window._lastSuggestion.weekly_plan || [];
        const dayMap = { 'شنبه': 0, 'یک‌شنبه': 1, 'دوشنبه': 2, 'سه‌شنبه': 3, 'چهارشنبه': 4, 'پنج‌شنبه': 5, 'جمعه': 6 };
        
        let count = 0;
        for (const day of weeklyPlan) {
            const dayNum = dayMap[day.day];
            if (dayNum === undefined) continue;
            
            for (const act of (day.activities || [])) {
                try {
                    await GROW.ajax(GROW.CONFIG.APP_URL + 'actions/plan_save.php', {
                        body: JSON.stringify({
                            action: 'save',
                            title: act.title,
                            type: 'weekly',
                            status: 'pending',
                            start_date: '<?= date('Y-m-d') ?>',
                            day_of_week: dayNum,
                        })
                    });
                    count++;
                } catch (e) {}
            }
        }

        GROW.toast(`${count} برنامه اضافه شد.`, 'success');
        setTimeout(() => window.location.href = '<?= APP_URL ?>pages/plans.php?type=weekly', 800);
    };

    // ========== افزودن به چک‌لیست ==========
    window.applyToChecklists = async function () {
        if (!window._lastSuggestion) return;

        const weeklyPlan = window._lastSuggestion.weekly_plan || [];
        const dayMap = { 'شنبه': 0, 'یک‌شنبه': 1, 'دوشنبه': 2, 'سه‌شنبه': 3, 'چهارشنبه': 4, 'پنج‌شنبه': 5, 'جمعه': 6 };

        let count = 0;
        for (const day of weeklyPlan) {
            const dayNum = dayMap[day.day];
            if (dayNum === undefined) continue;

            for (const act of (day.activities || [])) {
                try {
                    await GROW.ajax(GROW.CONFIG.APP_URL + 'actions/checklist_save.php', {
                        body: JSON.stringify({
                            action: 'save',
                            title: act.title,
                            type: 'daily',
                            is_routine: 1,
                            routine_days: [dayNum],
                        })
                    });
                    count++;
                } catch (e) {}
            }
        }

        GROW.toast(`${count} قالب چک‌لیست اضافه شد.`, 'success');
        setTimeout(() => window.location.href = '<?= APP_URL ?>pages/checklists.php', 800);
    };

    // ========== ذخیره پیشنهاد ==========
    window.saveSuggestion = async function () {
        if (!window._lastSuggestion) return;
        const s = window._lastSuggestion;

        try {
            const res = await GROW.ajax(API_URL, {
                body: JSON.stringify({
                    action: 'save',
                    title: s.title || 'برنامه پیشنهادی',
                    summary: s.summary || '',
                    weekly_plan: s.weekly_plan || [],
                    suggested_goals: s.suggested_goals || [],
                    tips: s.tips || [],
                })
            });

            if (res.ok) {
                GROW.toast('برنامه ذخیره شد.', 'success');
            } else {
                GROW.toast(res.error || 'خطا', 'error');
            }
        } catch (e) {
            GROW.toast('خطای شبکه', 'error');
        }
    };

    // ========== توابع کمکی ==========
    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str || '';
        return div.innerHTML;
    }

    function getIcon(name) {
        const icons = {
            'plus': '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>',
            'check-circle': '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            'save': '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>',
            'refresh': '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>',
        };
        return icons[name] || '';
    }
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>