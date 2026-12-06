<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

csrf_check_or_fail();

use GROW\Support\Response;

try {
    $payload = json_input();
    
    $interests = $payload['interests'] ?? [];
    $main_goal = trim((string) ($payload['main_goal'] ?? ''));
    $free_hours = (int) ($payload['free_hours'] ?? 0);

    if (!is_array($interests) || empty($interests)) {
        Response::error('حداقل یک علاقه انتخاب کن.', 400);
    }

    db()->beginTransaction();

    try {
        // ========== ذخیره پروفایل ==========
        $profile = get_profile();
        q(
            "UPDATE user_profile SET main_goal = ?, free_hours_per_week = ? WHERE id = 1",
            [$main_goal, $free_hours]
        );

        // ========== پاک کردن علایق قبلی ==========
        q("DELETE FROM user_interests");

        // ========== درج علایق جدید ==========
        $valid_levels = ['beginner', 'intermediate', 'advanced'];
        foreach ($interests as $item) {
            $cat = trim((string) ($item['category'] ?? ''));
            $level = $item['level'] ?? 'beginner';
            
            if (empty($cat)) continue;
            if (!in_array($level, $valid_levels, true)) {
                $level = 'beginner';
            }

            q(
                "INSERT INTO user_interests (category, level, is_active) VALUES (?, ?, 1)",
                [$cat, $level]
            );
        }

        db()->commit();

        Response::success([
            'count' => count($interests),
            'message' => 'علایق با موفقیت ذخیره شد.',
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