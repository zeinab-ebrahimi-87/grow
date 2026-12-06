<?php
declare(strict_types=1);

// ========== تنظیمات دیتابیس ==========
define('DB_HOST', getenv('GROW_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('GROW_DB_NAME') ?: 'grow_db');
define('DB_USER', getenv('GROW_DB_USER') ?: 'root');
define('DB_PASS', getenv('GROW_DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// ========== تنظیمات اپلیکیشن ==========
define('APP_NAME', 'GROW');
define('APP_NAME_FULL', 'GROW — سیستم توسعه فردی روزانه');
define('APP_TAGLINE', 'Goal · Review · Optimize · Win');
define('APP_URL', getenv('GROW_APP_URL') ?: 'http://localhost/GROW/');
define('APP_TIMEZONE', getenv('GROW_TIMEZONE') ?: 'Asia/Tehran');

// ========== کاربر (تک‌کاربره) ==========
// چون اپ شخصی است، اسم کاربر در اینجا ثابت است
define('USER_NAME', 'کاربر');

// ========== تنظیمات هوش مصنوعی ==========
// مقادیر پیش‌فرض؛ در دیتابیس (user_profile) هم قابل override هستند
define('AI_PROVIDER', 'local');            // openai | local | none
define('AI_API_KEY', '');                  // کلید OpenAI (اختیاری)
define('AI_MODEL', 'gpt-4o-mini');
define('AI_ENDPOINT', 'https://api.openai.com/v1/chat/completions');
define('AI_TIMEOUT', 45);

// ========== منطقه زمانی ==========
date_default_timezone_set(APP_TIMEZONE);

// ========== نمایش خطاها (در پروداکشن false کن) ==========
define('APP_DEBUG', getenv('GROW_DEBUG') === '1');
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// ========== شروع سشن ==========
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ========== بارگذاری وابستگی‌ها ==========
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// ========== Error Handler ==========
require_once __DIR__ . '/includes/error-handler.php';

// ========== Autoloader ساده ==========
spl_autoload_register(function (string $class): void {
    $prefix = 'GROW\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
}); 
