<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

csrf_check_or_fail();

use GROW\Support\Response;

try {
    $payload = json_input();
    $action = (string) ($payload['action'] ?? 'generate');

    // ========== دریافت لیست پیشنهادها ==========
    if ($action === 'list') {
        $rows = fetch_all("SELECT * FROM suggestions ORDER BY created_at DESC LIMIT 10");
        $result = array_map(function ($row) {
            $row['weekly_plan'] = json_decode($row['weekly_plan_json'], true);
            unset($row['weekly_plan_json']);
            return $row;
        }, $rows);

        Response::success(['items' => $result]);
    }

    // ========== ذخیره پیشنهاد ==========
    if ($action === 'save') {
        $title = trim((string) ($payload['title'] ?? 'برنامه پیشنهادی'));
        $summary = (string) ($payload['summary'] ?? '');
        $weekly_plan = $payload['weekly_plan'] ?? [];
        $suggested_goals = $payload['suggested_goals'] ?? [];
        $tips = $payload['tips'] ?? [];

        if (empty($weekly_plan)) {
            Response::error('برنامه هفتگی خالی است.', 400);
        }

        $full_json = json_encode([
            'weekly_plan' => $weekly_plan,
            'suggested_goals' => $suggested_goals,
            'tips' => $tips,
        ], JSON_UNESCAPED_UNICODE);

        q(
            "INSERT INTO suggestions (title, summary, weekly_plan_json, status) VALUES (?, ?, ?, 'active')",
            [$title, $summary, $full_json]
        );

        Response::success(['id' => last_id(), 'message' => 'برنامه پیشنهادی ذخیره شد.']);
    }

    // ========== تولید پیشنهاد جدید با AI ==========
    // دریافت داده‌های کاربر
    $profile = get_profile();
    $interests = fetch_all("SELECT * FROM user_interests WHERE is_active = 1");
    $active_goals = fetch_all("SELECT title, progress FROM goals WHERE status IN ('in_progress', 'pending') LIMIT 5");

    // دریافت تحلیل‌های اخیر (برای مشکلات قبلی)
    $latest_analysis = fetch_val(
        "SELECT result_json FROM ai_analyses ORDER BY created_at DESC LIMIT 1"
    );
    $analysis_data = $latest_analysis ? json_decode($latest_analysis, true) : null;
    $weaknesses = $analysis_data['نقاط_ضعف'] ?? [];

    // ساخت پرامپت
    $prompt = "تو یک مربی توسعه فردی متخصص هستی. بر اساس اطلاعات زیر، یک برنامه عملی هفتگی پیشنهاد بده.\n\n";
    
    $prompt .= "**اطلاعات کاربر:**\n";
    $prompt .= "- ساعت آزاد در هفته: " . (int) $profile['free_hours_per_week'] . " ساعت\n";
    $prompt .= "- هدف اصلی: " . ($profile['main_goal'] ?: 'مشخص نشده') . "\n\n";

    if (!empty($interests)) {
        $prompt .= "**علایق و سطوح:**\n";
        foreach ($interests as $int) {
            $level_label = ['beginner' => 'مبتدی', 'intermediate' => 'متوسط', 'advanced' => 'پیشرفته'][$int['level']] ?? $int['level'];
            $prompt .= "- {$int['category']} ({$level_label})\n";
        }
        $prompt .= "\n";
    }

    if (!empty($active_goals)) {
        $prompt .= "**اهداف فعلی:**\n";
        foreach ($active_goals as $g) {
            $prompt .= "- {$g['title']} (پیشرفت فعلی: {$g['progress']}٪)\n";
        }
        $prompt .= "\n";
    }

    if (!empty($weaknesses)) {
        $prompt .= "**چالش‌های اخیر (از تحلیل):**\n";
        foreach (array_slice($weaknesses, 0, 3) as $w) {
            $prompt .= "- {$w}\n";
        }
        $prompt .= "\n";
    }

    $prompt .= "**دستورالعمل:**\n";
    $prompt .= "- برنامه باید واقع‌بینانه و با ساعت آزاد کاربر هماهنگ باشه.\n";
    $prompt .= "- هر روز حداکثر ۳ فعالیت کوچک و قابل انجام باشه.\n";
    $prompt .= "- تعطیلات (جمعه) سبک‌تر باشه.\n\n";
    
    $prompt .= "خروجی باید **فقط** یک JSON خالص با این ساختار باشه (بدون markdown یا توضیح اضافه):\n";
    $prompt .= '{
        "title": "عنوان خلاصه برنامه",
        "summary": "یک پاراگراف توضیح",
        "weekly_plan": [
            {"day": "شنبه", "activities": [{"title": "...", "duration": "۳۰ دقیقه", "type": "مطالعه"}]},
            {"day": "یک‌شنبه", "activities": [...]}
        ],
        "suggested_goals": ["هدف ۱", "هدف ۲"],
        "tips": ["نکته ۱", "نکته ۲"]
    }';

    // ========== فراخوانی AI ==========
    $result = null;

    if (AI_PROVIDER === 'openai' && !empty(AI_API_KEY)) {
        $ai_response = call_openai($prompt);
        if ($ai_response && preg_match('/\{[\s\S]*\}/', $ai_response, $matches)) {
            $result = json_decode($matches[0], true);
        }
    }

    // ========== پیشنهاد محلی (اگر AI نبود) ==========
    if (!$result) {
        $result = generate_local_suggestion($interests, $profile, $active_goals);
    }

    Response::success(['suggestion' => $result]);

} catch (Throwable $e) {
    Response::error(
        APP_DEBUG ? $e->getMessage() : 'خطای سرور',
        500
    );
}

// ==================== توابع کمکی ====================

function call_openai(string $prompt): ?string
{
    $endpoint = 'https://api.openai.com/v1/chat/completions';
    $data = [
        'model' => AI_MODEL,
        'messages' => [
            ['role' => 'system', 'content' => 'You are a personal growth coach. Respond ONLY with valid JSON, no markdown.'],
            ['role' => 'user', 'content' => $prompt],
        ],
        'temperature' => 0.7,
        'max_tokens' => 2000,
        'response_format' => ['type' => 'json_object'], // خیلی مهم برای OpenAI
    ];

    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . AI_API_KEY,
        ],
        CURLOPT_TIMEOUT => 60,
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code !== 200 || !$response) return null;

    $json = json_decode($response, true);
    return $json['choices'][0]['message']['content'] ?? null;
}

/**
 * تولید پیشنهاد محلی (بدون AI)
 */
function generate_local_suggestion(array $interests, array $profile, array $active_goals): array
{
    $hours = (int) $profile['free_hours_per_week'] ?: 7;
    $daily_minutes = round(($hours / 7) * 60);
    
    // فعالیت‌های پیش‌فرض بر اساس علاقه‌مندی
    $default_activities = [
        'ورزش' => ['پیاده‌روی سبک', 'کشش و نرمش', 'تمرین بدنی'],
        'مطالعه' => ['مطالعه کتاب', 'مقاله خواندن', 'خلاصه‌نویسی'],
        'مهارت فنی' => ['تمرین کدنویسی', 'تماشای آموزش', 'پروژه کوچک'],
        'مالی' => ['بررسی هزینه‌ها', 'یادگیری سرمایه‌گذاری', 'پس‌انداز'],
        'روابط' => ['تماس با دوستان', 'وقت با خانواده', 'گفتگوی عمیق'],
        'سلامت روان' => ['مدیتیشن', 'ژورنال نویسی', 'نفس عمیق'],
        'خلاقیت' => ['نقاشی', 'نوشتن ایده', 'موسیقی'],
        'زبان' => ['تمرین لغت', 'گوش دادن پادکست', 'صحبت کردن'],
    ];

    $active_categories = array_column($interests, 'category');
    if (empty($active_categories)) {
        $active_categories = ['مطالعه', 'ورزش'];
    }

    $days = ['شنبه', 'یک‌شنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنج‌شنبه', 'جمعه'];
    $weekly_plan = [];

    foreach ($days as $i => $day) {
        $activities = [];
        $num_activities = $day === 'جمعه' ? 1 : min(3, count($active_categories));

        for ($j = 0; $j < $num_activities; $j++) {
            $category = $active_categories[($i + $j) % count($active_categories)];
            $options = $default_activities[$category] ?? ['فعالیت'];
            $title = $options[array_rand($options)];
            
            $activities[] = [
                'title' => $title,
                'duration' => ($daily_minutes > 0 ? round($daily_minutes / $num_activities) : 20) . ' دقیقه',
                'type' => $category,
            ];
        }

        $weekly_plan[] = [
            'day' => $day,
            'activities' => $activities,
        ];
    }

    $suggested_goals = [];
    foreach (array_slice($active_categories, 0, 2) as $cat) {
        $suggested_goals[] = "در حوزه‌ی {$cat}، ۳ بار در هفته تمرین کنم";
    }

    return [
        'title' => 'برنامه‌ی متعادل هفتگی',
        'summary' => "بر اساس علایق شما و {$hours} ساعت زمان آزاد در هفته، یک برنامه سبک و قابل اجرا طراحی شده. هدف این است که هر روز یک قدم کوچک در مسیر دلخواهت برداری.",
        'weekly_plan' => $weekly_plan,
        'suggested_goals' => $suggested_goals,
        'tips' => [
            'اگر یک روز برنامه‌ات رو انجام ندادی، خودت رو سرزنش نکن. فردا ادامه بده.',
            'برای شروع، فقط یک فعالیت رو انتخاب کن و کاملاً انجامش بده.',
            'یادت باشه: تداوم مهم‌تر از شدت است.',
        ],
    ];
}