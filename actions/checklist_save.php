<?php

require_once __DIR__ . '/../config.php';

csrf_check_or_fail();

header('Content-Type: application/json; charset=utf-8');

try {
    $input = json_input();
    $action = $input['action'] ?? 'save'; // save | delete | toggle_active

    // ========== حذف ==========
    if ($action === 'delete') {
        $id = (int)($input['id'] ?? 0);
        if ($id <= 0) json_response(['ok' => false, 'error' => 'شناسه نامعتبر.'], 400);

        $exists = fetch_one("SELECT id FROM checklist_templates WHERE id = ?", [$id]);
        if (!$exists) json_response(['ok' => false, 'error' => 'قالب پیدا نشد.'], 404);

        q("DELETE FROM checklist_templates WHERE id = ?", [$id]);
        json_response(['ok' => true, 'message' => 'قالب حذف شد.']);
    }

    // ========== تغییر وضعیت فعال/غیرفعال ==========
    if ($action === 'toggle_active') {
        $id = (int)($input['id'] ?? 0);
        $active = (int)($input['active'] ?? 0);
        if ($id <= 0) json_response(['ok' => false, 'error' => 'شناسه نامعتبر.'], 400);

        q("UPDATE checklist_templates SET is_active = ? WHERE id = ?", [$active, $id]);
        json_response(['ok' => true, 'message' => $active ? 'فعال شد.' : 'غیرفعال شد.']);
    }

    // ========== ذخیره / ویرایش ==========
    $id          = (int)($input['id'] ?? 0);
    $title       = trim((string)($input['title'] ?? ''));
    $description = trim((string)($input['description'] ?? ''));
    $type        = $input['type'] ?? 'daily';
    $is_routine  = (int)($input['is_routine'] ?? 0);
    $routine_days = $input['routine_days'] ?? []; // آرایه

    // اعتبارسنجی
    if (mb_strlen($title) < 2) {
        json_response(['ok' => false, 'error' => 'عنوان حداقل ۲ کاراکتر.'], 400);
    }
    if (!in_array($type, ['daily', 'weekly', 'monthly'], true)) {
        json_response(['ok' => false, 'error' => 'نوع نامعتبر.'], 400);
    }

    // پردازش روزهای روتین
    $routine_days_str = null;
    if ($is_routine && is_array($routine_days) && count($routine_days) > 0) {
        $valid_days = array_filter($routine_days, fn($d) => is_numeric($d) && $d >= 0 && $d <= 6);
        $routine_days_str = implode(',', $valid_days);
    }

    if ($id > 0) {
        // ویرایش
        $exists = fetch_one("SELECT id FROM checklist_templates WHERE id = ?", [$id]);
        if (!$exists) json_response(['ok' => false, 'error' => 'قالب پیدا نشد.'], 404);

        q(
            "UPDATE checklist_templates 
             SET title = ?, description = ?, type = ?, is_routine = ?, routine_days = ?
             WHERE id = ?",
            [$title, $description, $type, $is_routine, $routine_days_str, $id]
        );
        json_response(['ok' => true, 'id' => $id, 'message' => 'قالب به‌روزرسانی شد.']);
    } else {
        // ایجاد جدید
        $sort = (int)fetch_val("SELECT COALESCE(MAX(sort_order), 0) + 10 FROM checklist_templates");
        q(
            "INSERT INTO checklist_templates (title, description, type, is_routine, routine_days, is_active, sort_order)
             VALUES (?, ?, ?, ?, ?, 1, ?)",
            [$title, $description, $type, $is_routine, $routine_days_str, $sort]
        );
        $new_id = last_id();
        json_response(['ok' => true, 'id' => $new_id, 'message' => 'قالب ساخته شد.']);
    }

} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => APP_DEBUG ? $e->getMessage() : 'خطای سرور'], 500);
}