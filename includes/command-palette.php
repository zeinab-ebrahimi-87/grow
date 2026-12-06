<?php
/**
 * includes/command-palette.php
 * پالت دستورات (Ctrl+K)
 */
?>
<div id="commandPalette" class="command-palette-overlay">
    <div class="command-palette">
        <div class="command-search">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
            </svg>
            <input type="text" id="commandInput" placeholder="جستجوی صفحات، اهداف، برنامه‌ها... (Esc برای بستن)" autocomplete="off">
            <kbd>ESC</kbd>
        </div>
        <div class="command-list" id="commandList">
            <!-- آیتم‌ها با JS پر می‌شن -->
        </div>
        <div class="command-footer">
            <span>↑↓ برای جابجایی</span>
            <span>↵ برای رفتن</span>
        </div>
    </div>
</div>

<style>
.command-palette-overlay {
    position: fixed;
    inset: 0;
    background: rgba(17, 24, 39, 0.6);
    backdrop-filter: blur(4px);
    z-index: 10000;
    display: none;
    align-items: flex-start;
    justify-content: center;
    padding-top: 15vh;
}
.command-palette-overlay.open { display: flex; animation: fadeIn 0.15s ease; }
.command-palette {
    background: var(--card);
    width: 100%;
    max-width: 600px;
    border-radius: 16px;
    box-shadow: var(--shadow-xl);
    border: 1px solid var(--border);
    overflow: hidden;
    animation: modalIn 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.command-search {
    display: flex;
    align-items: center;
    padding: 16px;
    border-bottom: 1px solid var(--border-2);
    gap: 12px;
    color: var(--text-3);
}
.command-search input {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 16px;
    color: var(--text);
    outline: none;
}
.command-search kbd {
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 2px 6px;
    font-size: 11px;
    font-family: monospace;
}
.command-list {
    max-height: 400px;
    overflow-y: auto;
    padding: 8px;
}
.command-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border-radius: 8px;
    cursor: pointer;
    color: var(--text);
    transition: background 0.1s;
}
.command-item:hover, .command-item.active {
    background: var(--green-50);
    color: var(--green-700);
}
[data-theme="dark"] .command-item:hover,
[data-theme="dark"] .command-item.active {
    background: rgba(16, 185, 129, 0.15);
    color: var(--green-500);
}
.command-item svg { width: 18px; height: 18px; opacity: 0.7; }
.command-item span { font-size: 14px; font-weight: 500; }
.command-footer {
    padding: 8px 16px;
    background: var(--bg);
    border-top: 1px solid var(--border-2);
    display: flex;
    gap: 16px;
    font-size: 11px;
    color: var(--text-3);
}
</style>