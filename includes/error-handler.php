<?php
/**
 * includes/error-handler.php
 * مدیریت خطاهای PHP با صفحه زیبا
 */
declare(strict_types=1);

set_exception_handler(function (Throwable $e): void {
    // لاگ خطا
    error_log(sprintf(
        "[GROW Error] %s in %s:%d\nStack: %s",
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        $e->getTraceAsString()
    ));

    // نمایش صفحه زیبا
    if (APP_DEBUG) {
        show_error_page($e);
    } else {
        http_response_code(500);
        echo '<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><title>خطا</title>';
        echo '<link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">';
        echo '<style>body{font-family:Vazirmatn,sans-serif;background:#F9FAFB;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:20px;color:#111827;} .card{background:#fff;border-radius:16px;padding:40px;box-shadow:0 10px 15px -3px rgba(0,0,0,.1);max-width:500px;text-align:center;} h1{font-size:48px;margin:0 0 16px;} p{color:#6B7280;line-height:1.8;margin:0 0 24px;} a{background:#10B981;color:#fff;padding:12px 24px;border-radius:12px;text-decoration:none;display:inline-block;font-weight:500;} a:hover{background:#059669;}</style></head><body>';
        echo '<div class="card"><div style="font-size:64px;">🌱</div><h1>مشکلی پیش آمد</h1>';
        echo '<p>یه خطای غیرمنتظره رخ داد. نگران نباش، داده‌هات در امنیت هستن.</p>';
        echo '<a href="' . APP_URL . 'index.php">بازگشت به داشبورد</a></div></body></html>';
        exit;
    }
});

function show_error_page(Throwable $e): void
{
    $message = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    $file = htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8');
    $line = $e->getLine();
    $trace = htmlspecialchars($e->getTraceAsString(), ENT_QUOTES, 'UTF-8');
    $trace_lines = explode("\n", $trace);
    $short_trace = array_slice($trace_lines, 0, 8);
    $trace_html = implode("\n", array_map(fn($l) => htmlspecialchars($l, ENT_QUOTES, 'UTF-8'), $short_trace));

    echo '<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><title>خطا در GROW</title>';
    echo '<link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">';
    echo '<style>
        body{font-family:Vazirmatn,sans-serif;background:#0B0F14;color:#E6EDF3;margin:0;padding:24px;min-height:100vh;}
        .container{max-width:900px;margin:0 auto;}
        .badge{display:inline-block;background:#EF4444;color:#fff;padding:4px 12px;border-radius:999px;font-size:12px;font-weight:700;margin-bottom:16px;}
        h1{font-size:24px;margin:0 0 16px;color:#F87171;}
        .card{background:#161B22;border:1px solid #30363D;border-radius:12px;padding:20px;margin-bottom:16px;}
        .label{font-size:11px;color:#8B949E;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;font-weight:700;}
        .value{font-family:monospace;direction:ltr;text-align:left;background:#0B0F14;padding:12px;border-radius:8px;font-size:13px;overflow-x:auto;color:#E6EDF3;}
        .trace{font-family:monospace;direction:ltr;text-align:left;background:#0B0F14;padding:12px;border-radius:8px;font-size:11px;line-height:1.7;overflow-x:auto;color:#8B949E;white-space:pre-wrap;}
        a{color:#10B981;text-decoration:none;font-weight:500;} a:hover{text-decoration:underline;}
        .actions{margin-top:24px;display:flex;gap:12px;}
        .btn{background:#10B981;color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:600;font-size:14px;display:inline-block;}
        .btn:hover{background:#059669;text-decoration:none;}
        .btn-ghost{background:transparent;color:#8B949E;border:1px solid #30363D;}
        .btn-ghost:hover{background:#161B22;color:#E6EDF3;}
    </style></head><body>';
    echo '<div class="container">';
    echo '<div class="badge">⚠️ خطای دیباگ</div>';
    echo '<h1>🌱 مشکلی در GROW پیش اومد</h1>';
    
    echo '<div class="card">';
    echo '<div class="label">پیام خطا</div>';
    echo '<div class="value">' . $message . '</div>';
    echo '</div>';

    echo '<div class="card">';
    echo '<div class="label">محل خطا</div>';
    echo '<div class="value">' . $file . ':' . $line . '</div>';
    echo '</div>';

    echo '<div class="card">';
    echo '<div class="label">Stack Trace (۸ خط اول)</div>';
    echo '<div class="trace">' . $trace_html . '</div>';
    echo '</div>';

    echo '<div class="actions">';
    echo '<a href="' . APP_URL . 'index.php" class="btn">بازگشت به داشبورد</a>';
    echo '<a href="javascript:history.back()" class="btn btn-ghost">صفحه قبلی</a>';
    echo '</div>';

    echo '</div></body></html>';
    exit;
}