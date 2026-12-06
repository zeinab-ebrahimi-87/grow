<?php
$nav_items = [
    [
        'key'   => 'dashboard',
        'label' => 'داشبورد',
        'url'   => APP_URL . 'index.php',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
    ],
    [
        'key'   => 'plans',
        'label' => 'برنامه‌ریزی',
        'url'   => APP_URL . 'pages/plans.php',
        'icon'  => '<rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>',
    ],
    [
        'key'   => 'goals',
        'label' => 'هدف‌گذاری',
        'url'   => APP_URL . 'pages/goals.php',
        'icon'  => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
    ],
    [
        'key'   => 'checklists',
        'label' => 'چک‌لیست',
        'url'   => APP_URL . 'pages/checklists.php',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
    ],
    [
        'key'   => 'reviews',
        'label' => 'مرور',
        'url'   => APP_URL . 'pages/reviews.php',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.05 10.1c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>',
    ],
    [
        'key'   => 'analytics',
        'label' => 'تحلیل و پیشرفت',
        'url'   => APP_URL . 'pages/analytics.php',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
    ],
    [
        'key'   => 'suggestions',
        'label' => 'برنامه پیشنهادی',
        'url'   => APP_URL . 'pages/suggestions.php',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>',
    ],
];
?>
<aside class="sidebar">

    <!-- لوگوی GROW -->
    <a href="<?= APP_URL ?>index.php" class="brand">
        <div class="brand-logo">
            <span class="brand-letter l-g">G</span><span class="brand-letter l-r">R</span><span class="brand-letter l-o">O</span><span class="brand-letter l-w">W</span>
        </div>
        <span class="brand-tagline">Goal · Review · Optimize · Win</span>
    </a>

    <!-- منوی اصلی -->
    <nav class="nav">
        <div class="nav-label">منو</div>

        <?php foreach ($nav_items as $item): ?>
            <a href="<?= e($item['url']) ?>"
               class="nav-item <?= $active_nav === $item['key'] ? 'active' : '' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <?= $item['icon'] ?>
                </svg>
                <span><?= e($item['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- فوتر سایدبار - پروفایل کاربر -->
    <div class="sidebar-footer">
        <div class="avatar"><?= e(mb_substr(USER_NAME, 0, 1)) ?></div>
        <div style="flex:1;min-width:0;">
            <div style="font-weight:700;color:var(--text);font-size:14px;"><?= e(USER_NAME) ?></div>
            <div style="font-size:11px;color:var(--text-3);">در حال رشد 🌱</div>
        </div>
    </div>

</aside>