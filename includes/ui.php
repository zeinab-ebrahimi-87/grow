<?php
// ==================== آیکون‌های SVG ====================
function icon(string $name, int $size = 20): string
{
    $icons = [
        'check'       => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>',
        'check-circle'=> '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'x'           => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>',
        'x-circle'    => '<circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M15 9l-6 6M9 9l6 6"/>',
        'minus-circle'=> '<circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M8 12h8"/>',
        'plus'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>',
        'edit'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>',
        'trash'       => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>',
        'calendar'    => '<rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>',
        'clock'       => '<circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 6v6l4 2"/>',
        'target'      => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'flame'       => '<path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>',
        'star'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.05 10.1c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>',
        'chart'       => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
        'clipboard'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>',
        'inbox'       => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>',
        'sparkles'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>',
        'trending-up' => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
        'trending-down'=> '<polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/>',
        'info'        => '<circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4M12 8h.01"/>',
        'arrow-left'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>',
        'moon'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>',
        'message'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>',
        'user'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
        'refresh'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>',
        'save'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>',
        'settings'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/>',
        'list'        => '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>',
    ];
    $path = $icons[$name] ?? $icons['info'];
    return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg>';
}

// ==================== کارت آمار ====================
function stat_card(string $icon_name, string $value, string $label, string $color = 'green', string $trend = '', string $trend_dir = 'up'): string
{
    $cls = $color !== 'green' ? 'c-' . $color : '';
    $trend_html = '';
    if ($trend) {
        $trend_html = '<div class="stat-trend ' . $trend_dir . '">'
            . icon($trend_dir === 'up' ? 'trending-up' : 'trending-down', 14)
            . '<span>' . e($trend) . '</span></div>';
    }
    return '<div class="stat-card ' . $cls . '">'
        . '<div class="stat-icon">' . icon($icon_name, 22) . '</div>'
        . '<div class="stat-value">' . e($value) . '</div>'
        . '<div class="stat-label">' . e($label) . '</div>'
        . $trend_html
        . '</div>';
}

// ==================== بج وضعیت ====================
function status_badge(string $status): string
{
    $color = status_color($status);
    $label = status_label($status);
    return '<span class="badge badge-' . $color . '">' . e($label) . '</span>';
}

// ==================== Empty State ====================
function empty_state(string $icon_name, string $title, string $desc = '', string $action_html = ''): string
{
    return '<div class="empty">'
        . '<div class="empty-icon">' . icon($icon_name, 32) . '</div>'
        . '<div class="empty-title">' . e($title) . '</div>'
        . ($desc ? '<div class="empty-desc">' . e($desc) . '</div>' : '')
        . $action_html
        . '</div>';
}

// ==================== Modal ====================
function modal_start(string $id, string $title): string
{
    return '<div class="modal-backdrop" id="' . e($id) . '" data-modal="' . e($id) . '">
        <div class="modal" role="dialog">
            <div class="modal-header">
                <h3 class="modal-title">' . e($title) . '</h3>
                <button type="button" class="modal-close" data-close-modal="' . e($id) . '">' . icon('x', 18) . '</button>
            </div>
            <div class="modal-body">';
}

function modal_end(string $footer_html = ''): string
{
    $html = '</div>';
    if ($footer_html) {
        $html .= '<div class="modal-footer">' . $footer_html . '</div>';
    }
    $html .= '</div></div>';
    return $html;
}

// ==================== نوار پیشرفت ====================
function progress_bar(int $percent, string $color = 'green', string $size = ''): string
{
    $percent = max(0, min(100, $percent));
    $cls = $color !== 'green' ? ' ' . $color : '';
    $size_cls = $size ? ' progress-' . $size : '';
    return '<div class="progress' . $size_cls . '">'
        . '<div class="progress-bar' . $cls . '" style="width:' . $percent . '%"></div>'
        . '</div>';
}

// ==================== دکمه‌های وضعیت چک‌لیست ====================
function checklist_status_buttons(int $instance_id, string $current_status): string
{
    $statuses = [
        'done'     => ['icon' => 'check-circle', 'label' => 'انجام شد',  'cls' => 'active-done'],
        'partial'  => ['icon' => 'minus-circle', 'label' => 'نصفه',     'cls' => 'active-partial'],
        'not_done' => ['icon' => 'x-circle',     'label' => 'نشد',      'cls' => 'active-not_done'],
    ];
    $html = '<div class="status-group" data-instance-id="' . $instance_id . '">';
    foreach ($statuses as $key => $s) {
        $active = ($current_status === $key) ? ' ' . $s['cls'] : '';
        $html .= '<button type="button" class="status-btn' . $active . '" '
            . 'data-status="' . $key . '" data-instance-id="' . $instance_id . '">'
            . icon($s['icon'], 14)
            . '<span>' . $s['label'] . '</span>'
            . '</button>';
    }
    $html .= '</div>';
    return $html;
}

// ==================== سطح (Level) ====================
function level_label(string $level): string
{
    return [
        'beginner'     => 'مبتدی',
        'intermediate' => 'متوسط',
        'advanced'     => 'پیشرفته',
    ][$level] ?? $level;
}

// ==================== تب‌ها ====================
function tabs_start(string $group, array $tabs, string $active = 'daily'): string
{
    $html = '<div class="tabs" data-tabs="' . e($group) . '">';
    foreach ($tabs as $key => $label) {
        $cls = $active === $key ? ' active' : '';
        $html .= '<button type="button" class="tab' . $cls . '" data-tab="' . e($key) . '">' . e($label) . '</button>';
    }
    $html .= '</div>';
    return $html;
}

// ==================== باکس هشدار ====================
function alert_box(string $type, string $message): string
{
    $colors = [
        'info'    => ['bg' => 'var(--blue-50)',  'border' => '#BFDBFE', 'color' => 'var(--blue-600)'],
        'success' => ['bg' => 'var(--green-50)', 'border' => 'var(--green-200)', 'color' => 'var(--green-700)'],
        'warn'    => ['bg' => 'var(--amber-50)', 'border' => '#FDE68A', 'color' => 'var(--amber-600)'],
        'error'   => ['bg' => 'var(--red-50)',   'border' => '#FECACA', 'color' => 'var(--red-600)'],
    ];
    $c = $colors[$type] ?? $colors['info'];
    return '<div style="background:' . $c['bg'] . ';border:1px solid ' . $c['border'] . ';color:' . $c['color'] . ';'
        . 'border-radius:12px;padding:12px 16px;font-size:14px;display:flex;gap:8px;align-items:flex-start;">'
        . icon('info', 18)
        . '<div>' . e($message) . '</div></div>';
}