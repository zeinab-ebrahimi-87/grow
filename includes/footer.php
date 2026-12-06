<?php
/**
 * includes/footer.php
 */
?>
        </div>
    </main>
</div>

<nav class="mobile-nav">
    <div class="mobile-nav-inner">
        <a href="<?= APP_URL ?>index.php" class="mobile-nav-item <?= $active_nav === 'dashboard' ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span>داشبورد</span>
        </a>
        <a href="<?= APP_URL ?>pages/checklists.php" class="mobile-nav-item <?= $active_nav === 'checklists' ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            <span>چک‌لیست</span>
        </a>
        <a href="<?= APP_URL ?>pages/goals.php" class="mobile-nav-item <?= $active_nav === 'goals' ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
            <span>اهداف</span>
        </a>
        <a href="<?= APP_URL ?>pages/analytics.php" class="mobile-nav-item <?= $active_nav === 'analytics' ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            <span>تحلیل</span>
        </a>
        <a href="<?= APP_URL ?>pages/reviews.php" class="mobile-nav-item <?= $active_nav === 'reviews' ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.05 10.1c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            <span>مرور</span>
        </a>
    </div>
</nav>

<div class="toast-container"></div>

<!-- ⚡ Command Palette (Ctrl+K) -->
<?php if (file_exists(__DIR__ . '/command-palette.php')): ?>
    <?php require __DIR__ . '/command-palette.php'; ?>
<?php endif; ?>

<script src="<?= APP_URL ?>assets/app.js?v=<?= filemtime(__DIR__ . '/../assets/app.js') ?>"></script>
<script src="<?= APP_URL ?>assets/charts.js?v=<?= filemtime(__DIR__ . '/../assets/charts.js') ?>"></script>

</body>
</html>