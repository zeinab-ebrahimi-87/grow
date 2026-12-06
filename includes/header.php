<?php
/**
 * includes/header.php
 * هدر مشترک همه‌ی صفحات
 */
if (!defined('GROW_APP')) define('GROW_APP', true);

$page_title    = $page_title    ?? APP_NAME;
$page_icon     = $page_icon     ?? null;
$page_subtitle = $page_subtitle ?? null;
$active_nav    = $active_nav    ?? 'dashboard';
$page_actions  = $page_actions  ?? '';

$profile = get_profile();
$today_j = jdate_fa(date('Y-m-d'), 'l j F Y');
?>
<!doctype html>
<html lang="fa" dir="rtl" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#10B981">
<title><?= e($page_title) ?> | <?= APP_NAME ?></title>

<!-- ⚡ جلوگیری از پرش رنگ: تم رو قبل از رندر اعمال کن -->
<script>
    (function() {
        try {
            const saved = localStorage.getItem('grow-theme');
            const prefers = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            const theme = saved || prefers;
            document.documentElement.setAttribute('data-theme', theme);
        } catch (e) {}
    })();
</script>

<!-- فونت وزیرمتن -->
<link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">

<!-- استایل -->
<link rel="stylesheet" href="<?= APP_URL ?>assets/style.css">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<!-- پیکربندی برای JS -->
<script>
    window.APP_URL = <?= json_encode(APP_URL) ?>;
    window.CSRF_TOKEN = <?= json_encode(csrf_token()) ?>;
    window.FA = true;
</script>
</head>
<body>

<div class="app">

    <?php require __DIR__ . '/nav.php'; ?>

    <main class="main">
        <div class="content">

            <header class="header">
                <div class="header-title">
                    <h1><?= e($page_title) ?></h1>
                    <div class="header-sub">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                        <span><?= e($today_j) ?></span>
                        <?php if ($page_subtitle): ?>
                            <span style="color:var(--text-3)">·</span>
                            <span><?= e($page_subtitle) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="header-actions">
                    <?= $page_actions ?>
                    <?php require __DIR__ . '/theme-toggle.php'; ?>
                </div>
            </header>

            <?php
            $flash = flash_get();
            if ($flash):
            ?>
                <script>
                    window.FLASH = <?= json_encode($flash, JSON_UNESCAPED_UNICODE) ?>;
                </script>
            <?php endif; ?>