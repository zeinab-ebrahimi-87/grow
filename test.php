<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

error_reporting(E_ALL);
ini_set('display_errors', '1');

// ========== تست دیباگ Autoloader ==========
echo "<h2>🔍 دیباگ Autoloader</h2>";

$testClass = 'GROW\Repositories\PlanRepository';
$prefix = 'GROW\\';

echo "<p><strong>کلاس مورد نظر:</strong> <code>" . $testClass . "</code></p>";
echo "<p><strong>پیشوند:</strong> <code>" . $prefix . "</code></p>";

// چک می‌کنیم آیا کلاس با prefix شروع می‌شه
$starts = str_starts_with($testClass, $prefix);
echo "<p><strong>با prefix شروع می‌شه؟</strong> " . ($starts ? '✅ بله' : '❌ نه') . "</p>";

if ($starts) {
    $relative = substr($testClass, strlen($prefix));
    echo "<p><strong>بخش نسبی:</strong> <code>" . $relative . "</code></p>";
    
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';
    echo "<p><strong>مسیر کامل فایل:</strong> <code>" . $file . "</code></p>";
    
    echo "<p><strong>فایل وجود داره؟</strong> " . (file_exists($file) ? '✅ بله' : '❌ نه') . "</p>";
}

// ========== بررسی دستی فایل‌ها ==========
echo "<hr><h2>📂 بررسی مستقیم فایل‌ها</h2>";

$files = [
    'src/Repositories/PlanRepository.php',
    'src/Services/PlanService.php',
    'src/Support/Response.php',
];

foreach ($files as $f) {
    $path = __DIR__ . '/' . $f;
    echo "<p><code>" . $f . "</code> → " . (file_exists($path) ? '✅ وجود داره' : '❌ وجود نداره') . "</p>";
}

// ========== تست load ==========
echo "<hr><h2>🚀 تلاش برای لود کلاس</h2>";

try {
    $repo = new GROW\Repositories\PlanRepository(db());
    echo "✅ PlanRepository لود شد<br>";
} catch (Throwable $e) {
    echo "❌ خطا: " . $e->getMessage() . "<br>";
}