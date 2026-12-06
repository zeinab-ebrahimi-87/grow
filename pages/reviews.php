<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/ui.php';

// ========== تنظیمات ==========
$today = date('Y-m-d');

// بازه‌ی فعال از URL یا پیش‌فرض روزانه
$active_tab = in_array($_GET['period'] ?? '', ['daily', 'weekly', 'monthly'], true)
    ? $_GET['period']
    : 'daily';

// ========== تاریخ مرجع برای هر بازه ==========
function get_review_date(string $period): string
{
    return match ($period) {
        'daily'   => date('Y-m-d'),
        'weekly'  => date('Y-m-d', strtotime('saturday this week')) ?: date('Y-m-d'),
        'monthly' => date('Y-m-01'),
        default   => date('Y-m-d'),
    };
}

// ========== واکشی سوالات هر بازه ==========
$questions_by_period = [];
foreach (['daily', 'weekly', 'monthly'] as $period) {
    $questions_by_period[$period] = fetch_all(
        "SELECT * FROM review_questions 
         WHERE period = ? AND is_active = 1 
         ORDER BY sort_order, id",
        [$period]
    );
}

// ========== واکشی مرورهای قبلی ==========
$existing_reviews = [];
foreach (['daily', 'weekly', 'monthly'] as $period) {
    $review_date = get_review_date($period);
    $review = fetch_one(
        "SELECT * FROM reviews WHERE period = ? AND review_date = ?",
        [$period, $review_date]
    );

    if ($review) {
        $answers = fetch_all(
            "SELECT question_id, answer FROM review_answers WHERE review_id = ?",
            [$review['id']]
        );
        $answer_map = [];
        foreach ($answers as $a) {
            $answer_map[(int) $a['question_id']] = $a['answer'];
        }
        $existing_reviews[$period] = [
            'review'  => $review,
            'answers' => $answer_map,
        ];
    } else {
        $existing_reviews[$period] = null;
    }
}

// ========== آمار سریع ==========
$review_count_today = (int) fetch_val(
    "SELECT COUNT(*) FROM reviews WHERE review_date = ?",
    [$today]
);

$last_score = fetch_val(
    "SELECT score FROM reviews WHERE period = 'daily' ORDER BY review_date DESC LIMIT 1"
);

$total_reviews = (int) fetch_val("SELECT COUNT(*) FROM reviews");
$avg_score = (float) fetch_val("SELECT COALESCE(AVG(score), 0) FROM reviews");

// ========== تنظیمات صفحه ==========
$page_title    = 'مرور';
$page_subtitle = 'با خودت صادق باش';
$active_nav    = 'reviews';

require __DIR__ . '/../includes/header.php';
?>

<!-- ========== کارت‌های آمار ========== -->
<div class="grid grid-4 mb-6">
    <?= stat_card('star', $last_score ? fa_num((int)$last_score) . '/۱۰' : '—', 'آخرین امتیاز', 'amber') ?>
    <?= stat_card('calendar', fa_num($total_reviews), 'کل مرورها', 'blue') ?>
    <?= stat_card('chart', fa_num(round($avg_score, 1)) . '/۱۰', 'میانگین امتیاز', 'green') ?>
    <?= stat_card('check-circle', fa_num($review_count_today), 'مرور امروز', 'red') ?>
</div>

<!-- ========== تب‌ها ========== -->
<?= tabs_start('reviews', [
    'daily'   => 'روزانه',
    'weekly'  => 'هفتگی',
    'monthly' => 'ماهانه',
], $active_tab) ?>

<?php foreach (['daily', 'weekly', 'monthly'] as $period):
    $questions = $questions_by_period[$period];
    $existing = $existing_reviews[$period];
    $is_edit = $existing !== null;
    $review_date = get_review_date($period);
    $current_score = $existing['review']['score'] ?? 5;
    $current_answers = $existing['answers'] ?? [];
    $is_active_tab = ($active_tab === $period);
?>
    <div class="tab-panel <?= $is_active_tab ? 'active' : '' ?>"
         data-tab-panel="<?= $period ?>" data-tab-group="reviews">

        <div class="card mb-6">
            <div class="card-header">
                <div>
                    <div class="card-title">
                        <?= icon('star', 20) ?>
                        مرور <?= period_label($period) ?>
                        <?php if ($is_edit): ?>
                            <span class="badge badge-green" style="margin-right:8px;">
                                <?= icon('edit', 10) ?> قبلاً ثبت شده
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-subtitle">
                        <?= e(jdate_fa($review_date, 'l j F Y')) ?>
                        <?php if ($is_edit): ?>
                            · آخرین ویرایش: <?= e(jdate_fa($existing['review']['updated_at'], 'j F H:i')) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if (empty($questions)): ?>
                <?= empty_state(
                    'inbox',
                    'سوالی برای این بازه تعریف نشده',
                    'برو به setup.php و سوالات پیش‌فرض رو دوباره بساز.',
                    '<a href="' . APP_URL . 'setup.php" class="btn btn-primary">' . icon('refresh', 18) . ' راه‌اندازی</a>'
                ) ?>
            <?php else: ?>
                <!-- ========== اسلایدر امتیاز ========== -->
                <div class="card" style="background:var(--bg);margin-bottom:20px;">
                    <div class="slider-group">
                        <label class="form-label" style="font-size:14px;">
                            <?= icon('star', 16) ?> امتیاز کلی <?= period_label($period) ?>
                            <span class="req">*</span>
                        </label>
                        <div class="slider-value">
                            <span>امتیاز:</span>
                            <span id="scoreDisplay-<?= $period ?>"><?= fa_num($current_score) ?></span>
                            <span style="font-size:14px;color:var(--text-3);">از ۱۰</span>
                        </div>
                        <input type="range"
                               id="scoreSlider-<?= $period ?>"
                               min="1" max="10" step="1"
                               value="<?= $current_score ?>"
                               class="score-slider"
                               data-period="<?= $period ?>">
                        <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--text-3);margin-top:4px;">
                            <span>خیلی بد</span>
                            <span>متوسط</span>
                            <span>عالی</span>
                        </div>
                    </div>
                </div>

                <!-- ========== سوالات ========== -->
                <div id="questions-<?= $period ?>">
                    <?php foreach ($questions as $i => $q):
                        $qid = (int) $q['id'];
                        $answer = $current_answers[$qid] ?? '';
                    ?>
                        <div class="form-group">
                            <label class="form-label">
                                <span style="display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;background:var(--green-50);color:var(--green-600);border-radius:50%;font-size:12px;margin-left:6px;">
                                    <?= fa_num($i + 1) ?>
                                </span>
                                <?= e($q['question']) ?>
                            </label>
                            <textarea class="form-textarea review-answer"
                                      data-period="<?= $period ?>"
                                      data-question-id="<?= $qid ?>"
                                      placeholder="صادقانه بنویس..."
                                      style="min-height:80px;"><?= e($answer) ?></textarea>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- ========== دکمه‌های عملیات ========== -->
                <div class="flex items-center gap-3" style="margin-top:24px;flex-wrap:wrap;">
                    <button type="button"
                            class="btn btn-primary btn-lg save-review-btn"
                            data-period="<?= $period ?>">
                        <?= icon('save', 18) ?>
                        <?= $is_edit ? 'به‌روزرسانی' : 'ذخیره مرور' ?>
                    </button>

                    <?php if ($is_edit): ?>
                        <button type="button"
                                class="btn btn-secondary btn-lg delete-review-btn"
                                data-period="<?= $period ?>"
                                data-review-id="<?= (int) $existing['review']['id'] ?>">
                            <?= icon('trash', 18) ?> حذف
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>

<!-- ========== اسکریپت ========== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const API_URL = '<?= APP_URL ?>actions/review_save.php';

    // ========== اسلایدر امتیاز ==========
    document.querySelectorAll('.score-slider').forEach(slider => {
        const period = slider.dataset.period;
        const display = document.getElementById('scoreDisplay-' + period);

        const updateStyle = () => {
            const v = parseInt(slider.value, 10);
            display.textContent = GROW.faNum(v);

            // رنگ‌بندی
            slider.classList.remove('slider-1', 'slider-4', 'slider-7', 'slider-9');
            if (v <= 3) slider.classList.add('slider-1');
            else if (v <= 6) slider.classList.add('slider-4');
            else if (v <= 8) slider.classList.add('slider-7');
            else slider.classList.add('slider-9');
        };

        slider.addEventListener('input', updateStyle);
        updateStyle();
    });

    // ========== ذخیره ==========
    document.querySelectorAll('.save-review-btn').forEach(btn => {
        btn.addEventListener('click', async function () {
            const period = this.dataset.period;
            const slider = document.getElementById('scoreSlider-' + period);
            const score = parseInt(slider.value, 10);

            // جمع‌آوری پاسخ‌ها
            const answers = {};
            document.querySelectorAll(`.review-answer[data-period="${period}"]`).forEach(ta => {
                const qid = ta.dataset.questionId;
                const val = ta.value.trim();
                if (val.length > 0) {
                    answers[qid] = val;
                }
            });

            this.disabled = true;
            this.innerHTML = 'در حال ذخیره...';

            try {
                const res = await GROW.ajax(API_URL, {
                    body: JSON.stringify({
                        action: 'save',
                        period: period,
                        review_date: '<?= date('Y-m-d') ?>',
                        score: score,
                        answers: answers,
                    })
                });

                if (!res.ok) {
                    GROW.toast(res.error || 'خطا', 'error');
                    return;
                }

                GROW.toast(res.message, 'success');
                setTimeout(() => location.reload(), 800);

            } catch (e) {
                GROW.toast('خطای شبکه', 'error');
            } finally {
                this.disabled = false;
                this.innerHTML = '<?= icon('save', 18) ?> ذخیره مرور';
            }
        });
    });

    // ========== حذف ==========
    document.querySelectorAll('.delete-review-btn').forEach(btn => {
        btn.addEventListener('click', async function () {
            const reviewId = parseInt(this.dataset.reviewId, 10);
            if (!confirm('این مرور حذف بشه؟')) return;

            try {
                const res = await GROW.ajax(API_URL, {
                    body: JSON.stringify({ action: 'delete', id: reviewId })
                });

                if (!res.ok) {
                    GROW.toast(res.error || 'خطا', 'error');
                    return;
                }

                GROW.toast('مرور حذف شد.', 'success');
                setTimeout(() => location.reload(), 500);

            } catch (e) {
                GROW.toast('خطای شبکه', 'error');
            }
        });
    });
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>