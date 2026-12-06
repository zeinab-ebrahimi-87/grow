<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

csrf_check_or_fail();

use GROW\Support\Response;

try {
    $payload = json_input();
    $action = (string) ($payload['action'] ?? 'save');

    // ========== حذف مرور ==========
    if ($action === 'delete') {
        $id = (int) ($payload['id'] ?? 0);
        if ($id <= 0) {
            Response::error('شناسه نامعتبر است.', 400);
        }

        $exists = fetch_one("SELECT id FROM reviews WHERE id = ?", [$id]);
        if (!$exists) {
            Response::error('مرور پیدا نشد.', 404);
        }

        q("DELETE FROM reviews WHERE id = ?", [$id]);
        Response::success(['message' => 'مرور حذف شد.']);
    }

    // ========== ذخیره / به‌روزرسانی ==========
    $period      = (string) ($payload['period'] ?? '');
    $review_date = (string) ($payload['review_date'] ?? date('Y-m-d'));
    $score       = (int) ($payload['score'] ?? 0);
    $answers     = $payload['answers'] ?? []; // آرایه: [question_id => answer_text]

    // اعتبارسنجی
    if (!in_array($period, ['daily', 'weekly', 'monthly'], true)) {
        Response::error('نوع مرور نامعتبر است.', 400);
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $review_date)) {
        Response::error('تاریخ نامعتبر است.', 400);
    }

    if ($score < 1 || $score > 10) {
        Response::error('امتیاز باید بین ۱ تا ۱۰ باشد.', 400);
    }

    if (!is_array($answers)) {
        Response::error('پاسخ‌ها باید آرایه باشند.', 400);
    }

    // ========== بررسی وجود مرور قبلی ==========
    $existing = fetch_one(
        "SELECT id FROM reviews WHERE period = ? AND review_date = ?",
        [$period, $review_date]
    );

    db()->beginTransaction();

    try {
        if ($existing) {
            // به‌روزرسانی
            $review_id = (int) $existing['id'];
            q(
                "UPDATE reviews SET score = ? WHERE id = ?",
                [$score, $review_id]
            );

            // حذف پاسخ‌های قبلی و درج جدید
            q("DELETE FROM review_answers WHERE review_id = ?", [$review_id]);

            $is_update = true;
        } else {
            // ایجاد جدید
            q(
                "INSERT INTO reviews (period, review_date, score) VALUES (?, ?, ?)",
                [$period, $review_date, $score]
            );
            $review_id = last_id();

            $is_update = false;
        }

        // ========== ذخیره پاسخ‌ها ==========
        foreach ($answers as $question_id => $answer_text) {
            $question_id = (int) $question_id;
            $answer_text = trim((string) $answer_text);

            if ($question_id <= 0) {
                continue;
            }

            // فقط سوالاتی که وجود دارن
            $q_exists = fetch_one(
                "SELECT id FROM review_questions WHERE id = ?",
                [$question_id]
            );
            if (!$q_exists) {
                continue;
            }

            q(
                "INSERT INTO review_answers (review_id, question_id, answer) VALUES (?, ?, ?)",
                [$review_id, $question_id, $answer_text]
            );
        }

        db()->commit();

        Response::success([
            'id' => $review_id,
            'is_update' => $is_update,
            'message' => $is_update ? 'مرور به‌روزرسانی شد.' : 'مرور ذخیره شد.',
        ]);

    } catch (Throwable $e) {
        db()->rollBack();
        throw $e;
    }

} catch (Throwable $e) {
    Response::error(
        APP_DEBUG ? $e->getMessage() : 'خطای سرور',
        500
    );
}