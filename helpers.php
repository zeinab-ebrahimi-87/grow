<?php

// helpers.php - توابع کمکی عمومی

declare(strict_types=1);

// ========== بارگذاری jdf.php برای تاریخ شمسی ==========
// فایل jdf.php باید در libs/ باشد؛ اگر نبود، fallback می‌کنیم
if (file_exists(__DIR__ . '/libs/jdf.php')) {
    require_once __DIR__ . '/libs/jdf.php';
}

// ==================== خروجی امن ====================
function e(?string $str): string
{
    return htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ==================== ریدایرکت ====================
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

// ==================== پاسخ JSON ====================
function json_response($data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// ==================== خواندن ورودی JSON ====================
function json_input(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '[]', true);
    return is_array($data) ? $data : [];
}

// ==================== داده POST/GET امن ====================
function post(string $key, $default = null)
{
    return $_POST[$key] ?? $default;
}
function get(string $key, $default = null)
{
    return $_GET[$key] ?? $default;
}

// ==================== فلش مسیج ====================
function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function flash_get(): ?array
{
    if (empty($_SESSION['flash'])) return null;
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}

// ==================== توکن CSRF ====================
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_verify(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}
function csrf_check_or_fail(): void
{
    $token = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
    if (!csrf_verify($token)) {
        json_response(['ok' => false, 'error' => 'توکن امنیتی نامعتبر است.'], 403);
    }
}

// ==================== تاریخ شمسی ====================
/**
 * تاریخ شمسی خوانا (کاملاً مستقل، بدون تداخل با jdf.php)
 */
function jdate_fa(?string $date = null, string $format = 'j F Y'): string
{
    $ts = $date ? strtotime($date) : time();
    if (!$ts) $ts = time();

    if (function_exists('jdate')) {
        return jdate($format, $ts, '', 'Asia/Tehran', 'fa');
    }

    return date('Y-m-d', $ts);
}


// تاریخ امروز به شمسی

function jdate_today(string $format = 'j F Y'): string
{
    return jdate_fa(date('Y-m-d'), $format);  
}


// نام روز هفته فارسی
 
function jweekday(?string $date = null): string
{
    $ts = $date ? strtotime($date) : time();
    if (function_exists('jdate')) {
        return jdate('l', $ts, '', 'Asia/Tehran', 'fa');
    }
    $days = ['یکشنبه','دوشنبه','سه‌شنبه','چهارشنبه','پنجشنبه','جمعه','شنبه'];
    return $days[(int)date('w', $ts)];
}


// تبدیل اعداد به فارسی

function fa_num($n): string
{
    $en = ['0','1','2','3','4','5','6','7','8','9'];
    $fa = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
    return str_replace($en, $fa, (string)$n);
}

// ==================== لیبل‌ها ====================
function status_label(string $s): string
{
    return [
        'pending'     => 'در انتظار',
        'in_progress' => 'در حال انجام',
        'done'        => 'انجام شد',
        'partial'     => 'نصفه موند',
        'not_done'    => 'انجام نشد',
        'failed'      => 'شکست',
        'canceled'    => 'لغو شد',
    ][$s] ?? $s;
}

function status_color(string $s): string
{
    return [
        'pending'     => 'gray',
        'in_progress' => 'blue',
        'done'        => 'green',
        'partial'     => 'amber',
        'not_done'    => 'red',
        'failed'      => 'red',
        'canceled'    => 'gray',
    ][$s] ?? 'gray';
}

function period_label(string $p): string
{
    return ['daily' => 'روزانه', 'weekly' => 'هفتگی', 'monthly' => 'ماهانه'][$p] ?? $p;
}

// ==================== محاسبه streak ====================

// محاسبه‌ی زنجیره روزهای متوالی که چک‌لیست کامل انجام شده

function compute_streak(): int
{
    $rows = fetch_all(
        "SELECT date,
                SUM(status='done') AS done_cnt,
                COUNT(*) AS total
         FROM checklist_instances
         WHERE status IN ('done','partial','not_done')
           AND date <= CURDATE()
         GROUP BY date
         ORDER BY date DESC
         LIMIT 365"
    );

    if (empty($rows)) return 0;

    $byDate = [];
    foreach ($rows as $r) {
        $byDate[$r['date']] = $r;
    }

    $today = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));

    // اگه امروز هست ولی کامل نیست → streak فعلی از دیروز حساب می‌شه
    // اگه امروز هیچ رکوردی نداره → از دیروز شروع می‌کنیم
    $cursor = $today;
    if (!isset($byDate[$today]) || (int)$byDate[$today]['done_cnt'] !== (int)$byDate[$today]['total']) {
        $cursor = $yesterday;
    }

    $streak = 0;
    while (isset($byDate[$cursor])) {
        $r = $byDate[$cursor];
        if ((int)$r['total'] === 0) break;
        if ((int)$r['done_cnt'] !== (int)$r['total']) break;
        $streak++;
        $cursor = date('Y-m-d', strtotime($cursor . ' -1 day'));
    }

    return $streak;
}

// ==================== محاسبه درصد ====================
function pct(int $part, int $total): int
{
    if ($total <= 0) return 0;
    return (int) round(($part / $total) * 100);
}

// ==================== پروفایل کاربر ====================
function get_profile(): array
{
    $p = fetch_one("SELECT * FROM user_profile WHERE id = 1");
    if (!$p) {
        // ساخت رکورد پیش‌فرض اگر نبود
        q("INSERT INTO user_profile (id, free_hours_per_week, main_goal, ai_provider) VALUES (1, 0, '', 'local')");
        $p = fetch_one("SELECT * FROM user_profile WHERE id = 1");
    }
    return $p;
}

// ==================== بررسی وجود جدول ====================
function table_exists(string $table): bool
{
    try {
        $r = fetch_val(
            "SELECT COUNT(*) FROM information_schema.tables
             WHERE table_schema = ? AND table_name = ?",
            [DB_NAME, $table]
        );
        return (int)$r > 0;
    } catch (Throwable $e) {
        return false;
    }
}