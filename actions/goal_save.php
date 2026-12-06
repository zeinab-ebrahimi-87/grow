<?php
/**
 * actions/goal_save.php
 * ذخیره / ویرایش / حذف / تغییر وضعیت هدف
 */
require_once __DIR__ . '/../config.php';

csrf_check_or_fail();

header('Content-Type: application/json; charset=utf-8');

try {
    $input  = json_input();
    $action = $input['action'] ?? 'save';

    // ========== حذف ==========
    if ($action === 'delete') {
        $id = (int)($input['id'] ?? 0);
        if ($id <= 0) json_response(['ok' => false, 'error' => 'شناسه نامعتبر.'], 400);

        $exists = fetch_one("SELECT id FROM goals WHERE id = ?", [$id]);
        if (!$exists) json_response(['ok' => false, 'error' => 'هدف پیدا نشد.'], 404);

        q("DELETE FROM goals WHERE id = ?", [$id]);
        json_response(['ok' => true, 'message' => 'هدف حذف شد.']);
    }

    // ========== تغییر وضعیت ==========
    if ($action === 'change_status') {
        $id     = (int)($input['id'] ?? 0);
        $status = $input['status'] ?? '';
        $valid  = ['pending', 'in_progress', 'done', 'failed', 'canceled'];

        if ($id <= 0 || !in_array($status, $valid, true)) {
            json_response(['ok' => false, 'error' => 'ورودی نامعتبر.'], 400);
        }

        // اگه done → progress=100
        $progress = $status === 'done' ? 100 : null;

        if ($progress !== null) {
            q("UPDATE goals SET status = ?, progress = ? WHERE id = ?", [$status, $progress, $id]);
        } else {
            q("UPDATE goals SET status = ? WHERE id = ?", [$status, $id]);
        }

        json_response([
            'ok'       => true,
            'status'   => $status,
            'progress' => $progress,
            'message'  => 'وضعیت به‌روزرسانی شد.',
        ]);
    }

    // ========== تغییر پیشرفت ==========
    if ($action === 'update_progress') {
        $id       = (int)($input['id'] ?? 0);
        $progress = (int)($input['progress'] ?? 0);
        $progress = max(0, min(100, $progress));

        if ($id <= 0) json_response(['ok' => false, 'error' => 'شناسه نامعتبر.'], 400);

        // اگه progress=100 و وضعیت in_progress هست، خودکار done کن
        $goal = fetch_one("SELECT status FROM goals WHERE id = ?", [$id]);
        if (!$goal) json_response(['ok' => false, 'error' => 'هدف پیدا نشد.'], 404);

        $new_status = $goal['status'];
        if ($progress === 100 && in_array($goal['status'], ['pending', 'in_progress'], true)) {
            $new_status = 'done';
        } elseif ($progress < 100 && $goal['status'] === 'done') {
            $new_status = 'in_progress';
        }

        q("UPDATE goals SET progress = ?, status = ? WHERE id = ?", [$progress, $new_status, $id]);

        json_response([
            'ok'       => true,
            'progress' => $progress,
            'status'   => $new_status,
            'message'  => 'پیشرفت ذخیره شد.',
        ]);
    }

    // ========== ذخیره / ویرایش ==========
    $id          = (int)($input['id'] ?? 0);
    $title       = trim((string)($input['title'] ?? ''));
    $description = trim((string)($input['description'] ?? ''));
    $type        = $input['type'] ?? 'weekly';
    $parent_id   = isset($input['parent_id']) && $input['parent_id'] !== '' && $input['parent_id'] !== null
                    ? (int)$input['parent_id'] : null;
    $start_date  = $input['start_date'] ?? date('Y-m-d');
    $end_date    = $input['end_date'] ?? null;
    $progress    = (int)($input['progress'] ?? 0);
    $status      = $input['status'] ?? 'in_progress';

    // اعتبارسنجی
    if (mb_strlen($title) < 2) {
        json_response(['ok' => false, 'error' => 'عنوان حداقل ۲ کاراکتر.'], 400);
    }
    if (!in_array($type, ['daily', 'weekly', 'monthly'], true)) {
        json_response(['ok' => false, 'error' => 'نوع نامعتبر.'], 400);
    }
    if (!in_array($status, ['pending', 'in_progress', 'done', 'failed', 'canceled'], true)) {
        json_response(['ok' => false, 'error' => 'وضعیت نامعتبر.'], 400);
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date)) {
        $start_date = date('Y-m-d');
    }
    if ($end_date && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date)) {
        $end_date = null;
    }
    if ($end_date && $end_date < $start_date) {
        json_response(['ok' => false, 'error' => 'تاریخ پایان نمی‌تونه قبل از شروع باشه.'], 400);
    }

    $progress = max(0, min(100, $progress));
    if ($status === 'done') $progress = 100;

    // جلوگیری از حلقه در سلسله‌مراتب
    if ($parent_id !== null && $id > 0) {
        if ($parent_id === $id) {
            json_response(['ok' => false, 'error' => 'هدف نمی‌تونه والد خودش باشه.'], 400);
        }
        // چک کن والد خودش زیرمجموعه‌ی این هدف نباشه
        $cur = $parent_id;
        $guard = 0;
        while ($cur && $guard < 20) {
            $p = fetch_one("SELECT parent_id FROM goals WHERE id = ?", [$cur]);
            if (!$p) break;
            if ((int)($p['parent_id'] ?? 0) === $id) {
                json_response(['ok' => false, 'error' => 'حلقه در سلسله‌مراتب اهداف.'], 400);
            }
            $cur = (int)($p['parent_id'] ?? 0);
            $guard++;
        }
    }

    if ($id > 0) {
        $exists = fetch_one("SELECT id FROM goals WHERE id = ?", [$id]);
        if (!$exists) json_response(['ok' => false, 'error' => 'هدف پیدا نشد.'], 404);

        q(
            "UPDATE goals 
             SET title = ?, description = ?, type = ?, parent_id = ?, 
                 start_date = ?, end_date = ?, progress = ?, status = ?
             WHERE id = ?",
            [$title, $description, $type, $parent_id, $start_date, $end_date, $progress, $status, $id]
        );
        json_response(['ok' => true, 'id' => $id, 'message' => 'هدف به‌روزرسانی شد.']);
    } else {
        q(
            "INSERT INTO goals (title, description, type, parent_id, start_date, end_date, progress, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [$title, $description, $type, $parent_id, $start_date, $end_date, $progress, $status]
        );
        $new_id = last_id();
        json_response(['ok' => true, 'id' => $new_id, 'message' => 'هدف ساخته شد.']);
    }

} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => APP_DEBUG ? $e->getMessage() : 'خطای سرور'], 500);
}