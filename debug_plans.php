<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

use GROW\Repositories\PlanRepository;

$repo = new PlanRepository(db());

echo "<h2>📊 داده‌های دیتابیس</h2>";

echo "<h3>روزانه:</h3>";
$daily = $repo->findByType('daily');
echo "<p>تعداد: <strong>" . count($daily) . "</strong></p>";
echo "<pre style='background:#f0f0f0;padding:12px;direction:ltr;text-align:left;'>";
print_r($daily);
echo "</pre>";

echo "<h3>هفتگی:</h3>";
$weekly = $repo->findByType('weekly');
echo "<p>تعداد: <strong>" . count($weekly) . "</strong></p>";
echo "<pre style='background:#f0f0f0;padding:12px;direction:ltr;text-align:left;'>";
print_r($weekly);
echo "</pre>";

echo "<h3>ماهانه:</h3>";
$monthly = $repo->findByType('monthly');
echo "<p>تعداد: <strong>" . count($monthly) . "</strong></p>";
echo "<pre style='background:#f0f0f0;padding:12px;direction:ltr;text-align:left;'>";
print_r($monthly);
echo "</pre>";