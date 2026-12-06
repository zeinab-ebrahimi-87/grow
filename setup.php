<?php
/**
 * setup.php - ساخت دیتابیس، جداول و داده‌های اولیه
 * مسیر: /grow/setup.php
 *
 * یک بار این فایل را در مرورگر باز کنید: http://localhost/grow/setup.php
 * این فایل فقط برای راه‌اندازی اولیه است و پس از نصب باید از سرور حذف شود.
 */

declare(strict_types=1);
require_once __DIR__ . '/config.php';

// Reset-through-GET was removed: a browser link must never trigger destructive database changes.

// ========== مرحله ۰: ساخت دیتابیس اگر نبود ==========
try {
    $root = new PDO(
        sprintf('mysql:host=%s;charset=%s', DB_HOST, DB_CHARSET),
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $root->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "`
                 CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci");
} catch (Throwable $e) {
    die('<div style="font-family:tahoma;direction:rtl;padding:24px">
            <h3>خطا در ساخت دیتابیس</h3>
            <p>' . htmlspecialchars($e->getMessage()) . '</p>
         </div>');
}

// ========== اتصال به دیتابیس ==========
$pdo = new PDO(
    sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET),
    DB_USER,
    DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_persian_ci");

// Destructive database reset is intentionally not exposed by this installer.

// ========== ساخت جداول ==========
$tables = [];

// 1) plans
$tables[] = <<<SQL
CREATE TABLE IF NOT EXISTS `plans` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `type` ENUM('daily','weekly','monthly') NOT NULL DEFAULT 'daily',
    `start_date` DATE NOT NULL,
    `end_date` DATE NULL,
    `start_time` TIME NULL DEFAULT NULL COMMENT 'ساعت شروع برای برنامه روزانه',
    `end_time` TIME NULL DEFAULT NULL COMMENT 'ساعت پایان برای برنامه روزانه',
    `day_of_week` TINYINT NULL COMMENT '0=شنبه..6=جمعه، برای هفتگی',
    `week_of_month` TINYINT NULL COMMENT '1..4، برای ماهانه',
    `status` ENUM('pending','in_progress','done','failed','canceled') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_type_date` (`type`, `start_date`),
    INDEX `idx_status` (`status`),
    INDEX `idx_plan_slots` (`type`, `day_of_week`, `week_of_month`, `start_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
SQL;

// 2) goals
$tables[] = <<<SQL
CREATE TABLE IF NOT EXISTS `goals` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `parent_id` INT UNSIGNED NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `type` ENUM('daily','weekly','monthly') NOT NULL DEFAULT 'weekly',
    `start_date` DATE NOT NULL,
    `end_date` DATE NULL,
    `status` ENUM('pending','in_progress','done','failed','canceled') NOT NULL DEFAULT 'in_progress',
    `progress` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_goal_parent` FOREIGN KEY (`parent_id`) REFERENCES `goals`(`id`) ON DELETE SET NULL,
    INDEX `idx_goal_type` (`type`),
    INDEX `idx_goal_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
SQL;

// 3) checklist_templates
$tables[] = <<<SQL
CREATE TABLE IF NOT EXISTS `checklist_templates` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `type` ENUM('daily','weekly','monthly') NOT NULL DEFAULT 'daily',
    `is_routine` TINYINT(1) NOT NULL DEFAULT 0,
    `routine_days` VARCHAR(20) NULL COMMENT 'مثلا: 0,1,2,3,4,5,6 (0=شنبه)',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
SQL;

// 4) checklist_instances
$tables[] = <<<SQL
CREATE TABLE IF NOT EXISTS `checklist_instances` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `template_id` INT UNSIGNED NOT NULL,
    `date` DATE NOT NULL,
    `period` ENUM('daily','weekly','monthly') NOT NULL DEFAULT 'daily',
    `status` ENUM('pending','done','partial','not_done') NOT NULL DEFAULT 'pending',
    `reason` TEXT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_template_date` (`template_id`, `date`),
    CONSTRAINT `fk_ci_template` FOREIGN KEY (`template_id`) REFERENCES `checklist_templates`(`id`) ON DELETE CASCADE,
    INDEX `idx_ci_date` (`date`),
    INDEX `idx_ci_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
SQL;

// 5) review_questions
$tables[] = <<<SQL
CREATE TABLE IF NOT EXISTS `review_questions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `period` ENUM('daily','weekly','monthly') NOT NULL,
    `question` TEXT NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
SQL;

// 6) reviews
$tables[] = <<<SQL
CREATE TABLE IF NOT EXISTS `reviews` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `period` ENUM('daily','weekly','monthly') NOT NULL,
    `review_date` DATE NOT NULL,
    `score` TINYINT UNSIGNED NOT NULL DEFAULT 5 COMMENT 'امتیاز 1..10',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_period_date` (`period`, `review_date`),
    INDEX `idx_rev_date` (`review_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
SQL;

// 7) review_answers
$tables[] = <<<SQL
CREATE TABLE IF NOT EXISTS `review_answers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `review_id` INT UNSIGNED NOT NULL,
    `question_id` INT UNSIGNED NOT NULL,
    `answer` TEXT NULL,
    CONSTRAINT `fk_ra_review` FOREIGN KEY (`review_id`) REFERENCES `reviews`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ra_question` FOREIGN KEY (`question_id`) REFERENCES `review_questions`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uq_review_question` (`review_id`, `question_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
SQL;

// 8) ai_analyses
$tables[] = <<<SQL
CREATE TABLE IF NOT EXISTS `ai_analyses` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `analysis_date` DATE NOT NULL,
    `period` ENUM('week','month') NOT NULL DEFAULT 'month',
    `result_json` LONGTEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_ai_date` (`analysis_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
SQL;

// 9) user_interests
$tables[] = <<<SQL
CREATE TABLE IF NOT EXISTS `user_interests` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category` VARCHAR(100) NOT NULL,
    `level` ENUM('beginner','intermediate','advanced') NOT NULL DEFAULT 'beginner',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
SQL;

// 10) suggestions
$tables[] = <<<SQL
CREATE TABLE IF NOT EXISTS `suggestions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `summary` TEXT NULL,
    `weekly_plan_json` LONGTEXT NULL,
    `status` ENUM('active','archived','applied') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
SQL;

// 11) user_profile
$tables[] = <<<SQL
CREATE TABLE IF NOT EXISTS `user_profile` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `free_hours_per_week` INT NOT NULL DEFAULT 0,
    `main_goal` TEXT NULL,
    `api_key` VARCHAR(255) NULL,
    `ai_provider` ENUM('openai','local','none') NOT NULL DEFAULT 'local',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;
SQL;

// ========== اضافه کردن ستون‌های جدید به جدول plans (اگه وجود نداشته باشن) ==========
try {
    $pdo->exec("ALTER TABLE `plans` 
        ADD COLUMN `start_time` TIME NULL AFTER `end_date`,
        ADD COLUMN `end_time` TIME NULL AFTER `start_time`
    ");
} catch (PDOException $e) {
    // اگه ستون‌ها از قبل موجود بودن، خطا رو نادیده بگیر
}

// اجرا
foreach ($tables as $sql) {
    $pdo->exec($sql);
}

// ========== Seed (داده‌های اولیه) ==========
$logs = [];

// --- user_profile ---
$cnt = (int)$pdo->query("SELECT COUNT(*) FROM user_profile")->fetchColumn();
if ($cnt === 0) {
    $pdo->exec("INSERT INTO user_profile (id, free_hours_per_week, main_goal, ai_provider)
                VALUES (1, 10, 'می‌خواهم هر روز بهتر از دیروز باشم.', 'local')");
    $logs[] = '✅ پروفایل کاربر ساخته شد.';
}

// --- review_questions ---
$cnt = (int)$pdo->query("SELECT COUNT(*) FROM review_questions")->fetchColumn();
if ($cnt === 0) {
    $qs = [
        // daily
        ['daily', 'امروز چه کار خوبی انجام دادم؟', 1],
        ['daily', 'چه چیزی می‌توانست بهتر باشد؟', 2],
        ['daily', 'فردا مهم‌ترین کارم چیست؟', 3],
        ['daily', 'چه احساسی نسبت به امروز دارم؟', 4],
        // weekly
        ['weekly', 'این هفته بزرگ‌ترین دستاوردم چه بود؟', 1],
        ['weekly', 'چه مانعی بیشتر جلوی من بود؟', 2],
        ['weekly', 'چه الگویی در این هفته تکرار شد؟', 3],
        ['weekly', 'هفته آینده روی چه چیزی تمرکز کنم؟', 4],
        // monthly
        ['monthly', 'ماه گذشته چه پیشرفت واقعی داشتم؟', 1],
        ['monthly', 'کدام عادت‌ها را باید ترک کنم؟', 2],
        ['monthly', 'ماه بعد چه هدف بزرگی را انتخاب کنم؟', 3],
        ['monthly', 'درس بزرگ این ماه چه بود؟', 4],
    ];
    $st = $pdo->prepare("INSERT INTO review_questions (period, question, sort_order) VALUES (?,?,?)");
    foreach ($qs as $q) $st->execute($q);
    $logs[] = '✅ ۱۲ سؤال مرور پیش‌فرض اضافه شد.';
}

// --- checklist_templates (نمونه) ---
$cnt = (int)$pdo->query("SELECT COUNT(*) FROM checklist_templates")->fetchColumn();
if ($cnt === 0) {
    $tpls = [
        ['ورزش ۳۰ دقیقه',        'daily',   1, '0,1,2,3,4,5,6', 1, 10],
        ['مطالعه ۲۰ دقیقه',      'daily',   1, '0,1,2,3,4,5,6', 1, 20],
        ['مدیتیشن / تمرکز',      'daily',   1, '0,1,2,3,4,5,6', 1, 30],
        ['نوشتن ژورنال',         'daily',   1, '0,1,2,3,4,5,6', 1, 40],
        ['نوشیدن ۸ لیوان آب',    'daily',   1, '0,1,2,3,4,5,6', 1, 50],
        ['مرور هفتگی',           'weekly',  0, NULL,            1, 10],
        ['برنامه‌ریزی هفته',      'weekly',  0, NULL,            1, 20],
    ];
    $st = $pdo->prepare("INSERT INTO checklist_templates
        (title, type, is_routine, routine_days, is_active, sort_order)
        VALUES (?,?,?,?,?,?)");
    foreach ($tpls as $t) $st->execute($t);
    $logs[] = '✅ ۷ قالب چک‌لیست نمونه اضافه شد.';
}

// --- goals (نمونه) ---
$cnt = (int)$pdo->query("SELECT COUNT(*) FROM goals")->fetchColumn();
if ($cnt === 0) {
    $st = $pdo->prepare("INSERT INTO goals
        (title, description, type, start_date, end_date, status, progress)
        VALUES (?,?,?,?,?,?,?)");
    $st->execute([
        'ورزش روزانه',
        'حداقل ۳۰ دقیقه فعالیت بدنی در روز',
        'weekly',
        date('Y-m-d'),
        date('Y-m-d', strtotime('+7 days')),
        'in_progress',
        40
    ]);
    $logs[] = '✅ یک هدف نمونه اضافه شد.';
}

// --- plans (نمونه) ---
$cnt = (int)$pdo->query("SELECT COUNT(*) FROM plans")->fetchColumn();
if ($cnt === 0) {
    $st = $pdo->prepare("INSERT INTO plans
        (title, description, type, start_date, end_date, status)
        VALUES (?,?,?,?,?,?)");
    $st->execute([
        'خواندن ۳۰ صفحه کتاب',
        'کتاب «عادت‌های اتمی»',
        'daily',
        date('Y-m-d'),
        date('Y-m-d'),
        'pending'
    ]);
    $logs[] = '✅ یک برنامه نمونه اضافه شد.';
}

// ========== خروجی HTML زیبا ==========
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<title>راه‌اندازی | <?= APP_NAME ?></title>
<link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
<style>
    * { box-sizing: border-box; }
    body {
        font-family: Vazirmatn, Tahoma, sans-serif;
        background: #F9FAFB;
        color: #111827;
        margin: 0;
        padding: 40px 16px;
        line-height: 1.8;
    }
    .card {
        max-width: 720px;
        margin: 0 auto;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,.05);
        padding: 32px;
    }
    h1 { font-size: 24px; margin: 0 0 8px; color: #10B981; }
    .sub { color: #6B7280; margin-bottom: 24px; }
    .log {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        border-radius: 12px;
        padding: 16px 20px;
        margin: 16px 0;
    }
    .log ul { margin: 0; padding-right: 20px; }
    .actions { display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap; }
    .btn {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 12px 20px; border-radius: 12px;
        font-weight: 500; text-decoration: none;
        transition: all .2s ease;
        font-family: inherit; font-size: 15px;
    }
    .btn-primary { background: #10B981; color: #fff; }
    .btn-primary:hover { background: #059669; transform: translateY(-1px); }
    .btn-ghost { background: #F3F4F6; color: #374151; }
    .btn-ghost:hover { background: #E5E7EB; }
    code {
        background: #F3F4F6; padding: 2px 6px; border-radius: 6px;
        font-family: monospace; direction: ltr; display: inline-block;
    }
    .warn {
        background: #FEF3C7; border: 1px solid #FDE68A;
        border-radius: 12px; padding: 12px 16px; margin-top: 16px;
        font-size: 14px; color: #92400E;
    }
</style>
</head>
<body>
<div class="card">
    <h1>🚀 راه‌اندازی <?= APP_NAME ?></h1>
    <p class="sub"><?= APP_TAGLINE ?></p>

    <div class="log">
        <strong>گزارش:</strong>
        <ul>
            <?php if (empty($logs)): ?>
                <li>همه جداول از قبل موجود بودند.</li>
            <?php else: ?>
                <?php foreach ($logs as $l): ?>
                    <li><?= e($l) ?></li>
                <?php endforeach; ?>
            <?php endif; ?>
            <li>✅ همه جداول ساخته/بررسی شدند.</li>
        </ul>
    </div>

    <div class="warn">
        ⚠️ توصیه: فایل <code>setup.php</code> را بعد از راه‌اندازی از سرور حذف یا غیرفعال کن.
    </div>

    <div class="actions">
        <a class="btn btn-primary" href="<?= APP_URL ?>index.php">
            ورود به داشبورد →
        </a>
    </div>
</div>
</body>
</html>