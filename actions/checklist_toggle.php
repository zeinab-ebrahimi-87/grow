<?php
/**
 * actions/checklist_toggle.php
 * تغییر وضعیت چک‌لیست (AJAX)
 */
require_once __DIR__ . '/../config.php';

csrf_check_or_fail();

header('Content-Type: application/json; charset=utf-8');

try {
    // خواندن ورودی
    $input = json_input();
    
    $instance_id = (int)($input['instance_id'] ?? 0);
    $status      = $input['status'] ?? '';
    $reason      = trim((string)($input['reason'] ?? ''));

    // اعتبارسنجی
    $valid_statuses = ['done', 'partial', 'not_done', 'pending'];
    if (!in_array($status, $valid_statuses, true)) {
        json_response(['ok' => false, 'error' => 'وضعیت نامعتبر است.'], 400);
    }
    if ($instance_id <= 0) {
        json_response(['ok' => false, 'error' => 'شناسه نامعتبر است.'], 400);
    }
    if (in_array($status, ['partial', 'not_done']) && mb_strlen($reason) < 2) {
        json_response(['ok' => false, 'error' => 'برای نصفه/نشد باید دلیل بنویسی.'], 400);
    }

    // بررسی وجود
    $inst = fetch_one("SELECT id FROM checklist_instances WHERE id = ?", [$instance_id]);
    if (!$inst) {
        json_response(['ok' => false, 'error' => 'آیتم پیدا نشد.'], 404);
    }

    // آپدیت
    q(
        "UPDATE checklist_instances SET status = ?, reason = ? WHERE id = ?",
        [$status, ($status === 'done' || $status === 'pending') ? null : $reason, $instance_id]
    );

    // برگرداندن آمار به‌روز
    $stats = fetch_one(
        "SELECT 
            SUM(status='done') AS done_cnt,
            SUM(status='partial') AS partial_cnt,
            SUM(status='not_done') AS not_done_cnt,
            SUM(status='pending') AS pending_cnt,
            COUNT(*) AS total
         FROM checklist_instances
         WHERE date = ?",
        [date('Y-m-d')]
    );

    $total = (int)($stats['total'] ?? 0);
    $done  = (int)($stats['done_cnt'] ?? 0);
    
    json_response([
        'ok'     => true,
        'status' => $status,
        'stats'  => [
            'total'     => $total,
            'done'      => $done,
            'partial'   => (int)($stats['partial_cnt'] ?? 0),
            'not_done'  => (int)($stats['not_done_cnt'] ?? 0),
            'pending'   => (int)($stats['pending_cnt'] ?? 0),
            'percent'   => pct($done, $total),
        ],
        'message' => 'وضعیت به‌روزرسانی شد.',
    ]);

} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => APP_DEBUG ? $e->getMessage() : 'خطای سرور'], 500);
}