<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

csrf_check_or_fail();

use GROW\Support\Response;

try {
    $payload = json_input();
    $action = (string) ($payload['action'] ?? 'analyze');

    // ========== ذخیره تحلیل ==========
    if ($action === 'save') {
        $analysis = $payload['analysis'] ?? null;
        $period = (string) ($payload['period'] ?? 'month');
        
        if (!$analysis || !is_array($analysis)) {
            Response::error('داده تحلیل نامعتبر است.', 400);
        }

        $json = json_encode($analysis, JSON_UNESCAPED_UNICODE);
        
        q(
            "INSERT INTO ai_analyses (analysis_date, period, result_json) VALUES (?, ?, ?)",
            [date('Y-m-d'), $period, $json]
        );

        Response::success(['id' => last_id(), 'message' => 'تحلیل ذخیره شد.']);
    }

    // ========== دریافت آخرین تحلیل‌ها ==========
    if ($action === 'list') {
        $rows = fetch_all(
            "SELECT id, analysis_date, period, result_json, created_at 
             FROM ai_analyses 
             ORDER BY analysis_date DESC, id DESC 
             LIMIT 10"
        );
        
        $result = array_map(function ($row) {
            $row['result'] = json_decode($row['result_json'], true);
            unset($row['result_json']);
            return $row;
        }, $rows);

        Response::success(['items' => $result]);
    }

    // ========== تحلیل جدید با AI ==========
    $period = (string) ($payload['period'] ?? 'month'); // week | month
    $days = $period === 'week' ? 7 : 30;
    $start_date = date('Y-m-d', strtotime("-$days days"));

    // ========== جمع‌آوری داده‌ها ==========

    // 1. میانگین امتیاز مرور
    $avg_score = (float) fetch_val(
        "SELECT COALESCE(AVG(score), 0) FROM reviews WHERE review_date >= ?",
        [$start_date]
    );

    // 2. نرخ انجام چک‌لیست
    $checklist_stats = fetch_one(
        "SELECT 
            SUM(status='done') AS done,
            SUM(status='partial') AS partial,
            SUM(status='not_done') AS not_done,
            COUNT(*) AS total
         FROM checklist_instances WHERE date >= ?",
        [$start_date]
    );
    $total_checklist = (int) ($checklist_stats['total'] ?? 0);
    $done_checklist = (int) ($checklist_stats['done'] ?? 0);
    $completion_rate = $total_checklist > 0 ? round(($done_checklist / $total_checklist) * 100, 1) : 0;

    // 3. آیتم‌های partial و not_done
    $partial_items = fetch_all(
        "SELECT ct.title, ci.reason FROM checklist_instances ci
         JOIN checklist_templates ct ON ct.id = ci.template_id
         WHERE ci.date >= ? AND ci.status = 'partial' AND ci.reason IS NOT NULL
         LIMIT 10",
        [$start_date]
    );

    $not_done_items = fetch_all(
        "SELECT ct.title, ci.reason FROM checklist_instances ci
         JOIN checklist_templates ct ON ct.id = ci.template_id
         WHERE ci.date >= ? AND ci.status = 'not_done' AND ci.reason IS NOT NULL
         LIMIT 10",
        [$start_date]
    );

    // 4. روند (مقایسه با دوره‌ی قبل)
    $prev_start = date('Y-m-d', strtotime("-" . ($days * 2) . " days"));
    $prev_avg = (float) fetch_val(
        "SELECT COALESCE(AVG(score), 0) FROM reviews WHERE review_date >= ? AND review_date < ?",
        [$prev_start, $start_date]
    );
    
    $trend = 'ثابت';
    if ($avg_score > $prev_avg + 0.5) $trend = 'صعودی';
    elseif ($avg_score < $prev_avg - 0.5) $trend = 'نزولی';

    // 5. بهترین و ضعیف‌ترین روز
    $best_day_data = fetch_one(
        "SELECT DAYNAME(date) AS day_name, SUM(status='done') AS done, COUNT(*) AS total,
                (SUM(status='done') / COUNT(*)) AS ratio
         FROM checklist_instances WHERE date >= ?
         GROUP BY date ORDER BY ratio DESC LIMIT 1",
        [$start_date]
    );
    $worst_day_data = fetch_one(
        "SELECT DAYNAME(date) AS day_name, SUM(status='done') AS done, COUNT(*) AS total,
                (SUM(status='done') / COUNT(*)) AS ratio
         FROM checklist_instances WHERE date >= ?
         GROUP BY date ORDER BY ratio ASC LIMIT 1",
        [$start_date]
    );

    $best_day = $best_day_data ? $best_day_data['day_name'] : '—';
    $worst_day = $worst_day_data ? $worst_day_data['day_name'] : '—';

    // 6. خلاصه پاسخ‌های مرور (چند نمونه)
    $review_summaries = fetch_all(
        "SELECT ra.answer, rq.question FROM review_answers ra
         JOIN reviews r ON r.id = ra.review_id
         JOIN review_questions rq ON rq.id = ra.question_id
         WHERE r.review_date >= ? AND ra.answer IS NOT NULL AND ra.answer != ''
         ORDER BY r.review_date DESC LIMIT 5",
        [$start_date]
    );

    // ========== ساخت پرامپت ==========
    $prompt = "تو یک مربی توسعه فردی هستی. بر اساس داده‌های زیر، تحلیلی کوتاه، صمیمی و کاربردی به فارسی بده.\n\n";
    $prompt .= "داده‌های " . ($period === 'week' ? '۷' : '۳۰') . " روز اخیر:\n\n";
    $prompt .= "- میانگین امتیاز مرور: " . round($avg_score, 1) . "/۱۰\n";
    $prompt .= "- نرخ انجام چک‌لیست: {$completion_rate}%\n";
    
    if (!empty($partial_items)) {
        $prompt .= "- آیتم‌های نصفه‌کاره:\n";
        foreach ($partial_items as $p) {
            $prompt .= "  * {$p['title']} (دلیل: {$p['reason']})\n";
        }
    }
    
    if (!empty($not_done_items)) {
        $prompt .= "- آیتم‌های انجام‌نشده:\n";
        foreach ($not_done_items as $n) {
            $prompt .= "  * {$n['title']} (دلیل: {$n['reason']})\n";
        }
    }
    
    $prompt .= "- روند: {$trend}\n";
    $prompt .= "- بهترین روز: {$best_day}\n";
    $prompt .= "- ضعیف‌ترین روز: {$worst_day}\n";
    
    if (!empty($review_summaries)) {
        $prompt .= "- خلاصه پاسخ‌های مرور:\n";
        foreach ($review_summaries as $rs) {
            $prompt .= "  * {$rs['question']}: " . mb_substr($rs['answer'], 0, 100) . "\n";
        }
    }
    
    $prompt .= "\nخروجی به این ساختار (فقط JSON خالص، بدون هیچ متن اضافه):\n";
    $prompt .= '{"نقاط_قوت": ["...", "..."], "نقاط_ضعف": ["...", "..."], "الگوها": ["...", "..."], "پیشنهادات": ["...", "..."], "پیام_انگیزشی": "..."}';

    // ========== فراخوانی AI ==========
    $analysis = null;
    
    if (AI_PROVIDER === 'openai' && !empty(AI_API_KEY)) {
        $ai_response = call_openai($prompt);
        if ($ai_response) {
            // تلاش برای پارس JSON
            $json_match = null;
            if (preg_match('/\{[\s\S]*\}/', $ai_response, $matches)) {
                $json_match = $matches[0];
            }
            if ($json_match) {
                $analysis = json_decode($json_match, true);
            }
        }
    }

    // ========== اگه AI نبود، تحلیل لوکال ==========
    if (!$analysis) {
        $analysis = generate_local_analysis([
            'avg_score' => $avg_score,
            'completion_rate' => $completion_rate,
            'partial_items' => $partial_items,
            'not_done_items' => $not_done_items,
            'trend' => $trend,
            'best_day' => $best_day,
            'worst_day' => $worst_day,
        ]);
    }

    Response::success([
        'analysis' => $analysis,
        'source' => (AI_PROVIDER === 'openai' && !empty(AI_API_KEY)) ? 'ai' : 'local',
        'stats' => [
            'avg_score' => round($avg_score, 1),
            'completion_rate' => $completion_rate,
            'trend' => $trend,
            'best_day' => $best_day,
            'worst_day' => $worst_day,
        ]
    ]);

} catch (Throwable $e) {
    Response::error(
        APP_DEBUG ? $e->getMessage() : 'خطای سرور',
        500
    );
}

// ==================== توابع کمکی ====================

/**
 * فراخوانی OpenAI API
 */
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
        'max_tokens' => 1500,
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
        CURLOPT_TIMEOUT => 45,
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code !== 200 || !$response) {
        return null;
    }

    $json = json_decode($response, true);
    return $json['choices'][0]['message']['content'] ?? null;
}

/**
 * تحلیل محلی (بدون AI)
 */
function generate_local_analysis(array $data): array
{
    $avg = $data['avg_score'];
    $rate = $data['completion_rate'];

    // نقاط قوت
    $strengths = [];
    if ($avg >= 7) {
        $strengths[] = "میانگین امتیاز مرورهات ({$avg}/۱۰) نشون می‌ده حالت خوبه و از مسیرت راضی هستی.";
    }
    if ($rate >= 70) {
        $strengths[] = "نرخ انجام چک‌لیستت ({$rate}%) بالاست — یعنی پیگیر و متعهد هستی.";
    }
    if ($data['best_day'] !== '—') {
        $strengths[] = "بهترین روزت «{$data['best_day']}» بود. ببین چه چیزی اون روز رو متفاوت کرد.";
    }
    if (empty($strengths)) {
        $strengths[] = "همین که داری داده‌ها رو ثبت می‌کنی و پیگیری می‌کنی، خودش یک قدم بزرگه.";
    }

    // نقاط ضعف
    $weaknesses = [];
    if ($avg < 5) {
        $weaknesses[] = "میانگین امتیازت ({$avg}/۱۰) پایینه — شاید فشار زیادی روی خودت گذاشتی.";
    }
    if ($rate < 50) {
        $weaknesses[] = "نرخ انجام چک‌لیستت ({$rate}%) پایینه — شاید اهدافت خیلی بزرگ هستن.";
    }
    if (!empty($data['not_done_items'])) {
        $reasons = array_filter(array_column($data['not_done_items'], 'reason'));
        if (!empty($reasons)) {
            $weaknesses[] = "چند آیتم انجام نشدن: " . implode('، ', array_slice($reasons, 0, 2));
        }
    }
    if (empty($weaknesses)) {
        $weaknesses[] = "نقطه‌ضعف واضحی پیدا نشد. به همین روند ادامه بده!";
    }

    // الگوها
    $patterns = [];
    if ($data['trend'] === 'صعودی') {
        $patterns[] = "روندت صعودیه — داری بهتر می‌شی. اینو جشن بگیر! 🎉";
    } elseif ($data['trend'] === 'نزولی') {
        $patterns[] = "روندت نزولیه — وقتشه یه نفس عمیق بکشی و به خودت استراحت بدی.";
    } else {
        $patterns[] = "روندت ثابته — یعنی تو یه مسیر پایدار هستی. حالا وقت پیشرفته.";
    }
    if (!empty($data['partial_items'])) {
        $patterns[] = "آیتم‌های «نصفه» نشون می‌ده بعضی وقتا شروع می‌کنی ولی تمومش نمی‌کنی. شاید بهتر باشه اهدافت رو کوچیک‌تر کنی.";
    }
    if ($data['worst_day'] !== '—') {
        $patterns[] = "ضعیف‌ترین روزت «{$data['worst_day']}» بود. برنامه‌ریزی برای این روز رو سبک‌تر کن.";
    }

    // پیشنهادات
    $suggestions = [];
    if ($rate < 70) {
        $suggestions[] = "تعداد چک‌لیست‌های روزانه‌ت رو کم کن — ۳ تا ۵ آیتم کوچیک بهتر از ۱۰ آیتم بزرگه.";
    }
    if (!empty($data['not_done_items'])) {
        $suggestions[] = "برای آیتم‌هایی که مرتب انجام نمی‌شن، دلیل واقعی رو پیدا کن. شاید اصلاً لازم نیستن.";
    }
    $suggestions[] = "هر شب ۵ دقیقه مرور کن. همین کار ساده، هفته‌ها فرق رو نشون می‌ده.";
    $suggestions[] = "یه هدف کوچیک برای فردا انتخاب کن که حتی توی بدترین روزت هم بتونی انجامش بدی.";

    // پیام انگیزشی
    $messages = [
        "تو داری رشد می‌کنی. هر روز یه قدم کوچیک، یه سال دیگه یه آدم دیگه‌ست. 🌱",
        "پیشرفت خطی نیست. روزهای بد هم بخشی از مسیرن. ادامه بده. 💪",
        "به خودت افتخار کن که داری تلاش می‌کنی. خیلی‌ها حتی شروع هم نمی‌کنن. ✨",
        "تغییرات کوچیک، نتایج بزرگ می‌سازن. تو توی مسیر درستی هستی. 🚀",
    ];
    $message = $messages[array_rand($messages)];

    return [
        'نقاط_قوت' => $strengths,
        'نقاط_ضعف' => $weaknesses,
        'الگوها' => $patterns,
        'پیشنهادات' => $suggestions,
        'پیام_انگیزشی' => $message,
    ];
}