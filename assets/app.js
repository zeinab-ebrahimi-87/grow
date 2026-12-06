
(function () {
    'use strict';

    // ==================== پیکربندی ====================
    const CONFIG = {
        APP_URL: window.APP_URL || '/grow/',
        CSRF: window.CSRF_TOKEN || '',
        TOAST_DURATION: 3000,
    };

    // ==================== Toast ====================
    function ensureToastContainer() {
        let c = document.querySelector('.toast-container');
        if (!c) {
            c = document.createElement('div');
            c.className = 'toast-container';
            document.body.appendChild(c);
        }
        return c;
    }

    const ICONS = {
        success: '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>',
        error:   '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M15 9l-6 6M9 9l6 6"/></svg>',
        info:    '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4M12 8h.01"/></svg>',
        warn:    '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4M12 17h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>',
    };

    function toast(message, type = 'success') {
        const container = ensureToastContainer();
        const el = document.createElement('div');
        el.className = 'toast ' + type;
        el.innerHTML = (ICONS[type] || ICONS.info) + '<span>' + message + '</span>';
        container.appendChild(el);

        // انیمیشن پیشرفت
        const progress = document.createElement('div');
        progress.style.cssText = `
            position: absolute;
            bottom: 0;
            right: 0;
            height: 3px;
            background: var(--${type === 'success' ? 'green' : type === 'error' ? 'red' : type === 'warn' ? 'amber' : 'blue'}-500);
            width: 100%;
            border-radius: 0 0 12px 0;
            animation: toastProgress ${CONFIG.TOAST_DURATION}ms linear forwards;
        `;
        el.style.position = 'relative';
        el.style.overflow = 'hidden';
        el.appendChild(progress);

        // اضافه کردن کی‌فریم اگه نبود
        if (!document.getElementById('toast-progress-style')) {
            const style = document.createElement('style');
            style.id = 'toast-progress-style';
            style.textContent = '@keyframes toastProgress { from { width: 100%; } to { width: 0%; } }';
            document.head.appendChild(style);
        }

        // کلیک روی toast = بستن
        el.style.cursor = 'pointer';
        el.addEventListener('click', () => removeToast(el));

        setTimeout(() => removeToast(el), CONFIG.TOAST_DURATION);
    }

    function removeToast(el) {
        if (!el || !el.parentElement) return;
        el.classList.add('hide');
        setTimeout(() => el.remove(), 250);
    }

    // ==================== Modal ====================
    function openModal(id) {
        const m = document.getElementById(id);
        if (!m) return;
        m.classList.add('open');
        document.body.style.overflow = 'hidden';
        // فوکوس روی اولین input
        setTimeout(() => {
            const first = m.querySelector('input:not([type=hidden]), textarea, select');
            if (first) first.focus();
        }, 100);
    }

    function closeModal(id) {
        const m = document.getElementById(id);
        if (!m) return;
        m.classList.remove('open');
        document.body.style.overflow = '';
    }

    // بستن با کلیک روی دکمه‌های data-close-modal
    document.addEventListener('click', (e) => {
        const closeBtn = e.target.closest('[data-close-modal]');
        if (closeBtn) {
            e.preventDefault();
            const modalId = closeBtn.getAttribute('data-close-modal');
            closeModal(modalId);
        }
    });
    
    // بستن با کلیک روی backdrop
    document.addEventListener('click', (e) => {
        if (e.target.classList && e.target.classList.contains('modal-backdrop')) {
            e.target.classList.remove('open');
            document.body.style.overflow = '';
        }
    });

    // بستن با Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-backdrop.open').forEach(m => {
                m.classList.remove('open');
            });
            document.body.style.overflow = '';
        }
    });

    // ==================== AJAX ====================
    async function ajax(url, options = {}) {
        const opts = {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': CONFIG.CSRF,
            },
            ...options,
        };

        try {
            const res = await fetch(url, opts);
            const text = await res.text();
            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                console.error('Invalid JSON:', text);
                throw new Error('پاسخ سرور نامعتبر است.');
            }
            if (!res.ok && !data.error) {
                throw new Error('خطای سرور: ' + res.status);
            }
            return data;
        } catch (err) {
            console.error('AJAX Error:', err);
            throw err;
        }
    }

    // AJAX با داده‌ی فرم
    async function ajaxForm(url, formData) {
        const opts = {
            method: 'POST',
            body: formData,
        };
        try {
            const res = await fetch(url, opts);
            const text = await res.text();
            let data;
            try { data = JSON.parse(text); }
            catch (e) {
                console.error('Invalid JSON:', text);
                throw new Error('پاسخ سرور نامعتبر است.');
            }
            return data;
        } catch (err) {
            console.error('AJAX Form Error:', err);
            throw err;
        }
    }

    // ==================== Tabs ====================
    function initTabs() {
        document.querySelectorAll('[data-tabs]').forEach(wrapper => {
            const tabs = wrapper.querySelectorAll('.tab');
            const panels = document.querySelectorAll(
                '[data-tab-panel][data-tab-group="' + wrapper.dataset.tabs + '"]'
            );

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const target = tab.dataset.tab;
                    tabs.forEach(t => t.classList.toggle('active', t === tab));
                    panels.forEach(p => {
                        p.classList.toggle('active', p.dataset.tabPanel === target);
                    });
                });
            });
        });
    }

    // ==================== Helper: تبدیل تاریخ ====================
    function faNum(n) {
        const en = '0123456789';
        const fa = '۰۱۲۳۴۵۶۷۸۹';
        return String(n).replace(/[0-9]/g, d => fa[en.indexOf(d)]);
    }

    // ==================== Helper: Skeleton ====================
    function showSkeleton(container) {
        if (!container) return;
        container.dataset.original = container.innerHTML;
        container.innerHTML = '<div class="skeleton skeleton-card"></div>';
    }

    function hideSkeleton(container) {
        if (!container || !container.dataset.original) return;
        container.innerHTML = container.dataset.original;
        delete container.dataset.original;
    }

    // ==================== Debounce ====================
    function debounce(fn, delay = 300) {
        let timer;
        return function (...args) {
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(this, args), delay);
        };
    }

    // ==================== مقدار اسلایدر ====================
    function initSliders() {
        document.querySelectorAll('input[type="range"]').forEach(slider => {
            const out = document.querySelector('[data-slider-value="' + slider.id + '"]');
            if (!out) return;

            const update = () => {
                const v = parseInt(slider.value, 10);
                out.textContent = faNum(v);

                // رنگ‌بندی
                slider.classList.remove('slider-1', 'slider-4', 'slider-7', 'slider-9');
                if (v <= 3) slider.classList.add('slider-1');
                else if (v <= 6) slider.classList.add('slider-4');
                else if (v <= 8) slider.classList.add('slider-7');
                else slider.classList.add('slider-9');
            };

            slider.addEventListener('input', update);
            update();
        });
    }

    // ==================== Confirm ====================
    function confirmDialog(message) {
        return window.confirm(message);
    }

    // ==================== شمارنده‌ی عددی ====================
    function animateNumber(el, from, to, duration = 600) {
        if (!el) return;
        const start = performance.now();
        const step = (now) => {
            const p = Math.min((now - start) / duration, 1);
            const val = Math.floor(from + (to - from) * (1 - Math.pow(1 - p, 3)));
            el.textContent = faNum(val);
            if (p < 1) requestAnimationFrame(step);
            else el.textContent = faNum(to);
        };
        requestAnimationFrame(step);
    }

    // ==================== ریست فرم ====================
    function resetForm(form) {
        if (!form) return;
        form.reset();
        form.querySelectorAll('input[type=hidden][name=id]').forEach(i => i.value = '');
    }

    // ==================== مقدارگذاری فرم ====================
    function fillForm(form, data) {
        if (!form || !data) return;
        Object.keys(data).forEach(key => {
            const el = form.querySelector('[name="' + key + '"]');
            if (!el) return;
            if (el.type === 'checkbox') el.checked = !!data[key];
            else el.value = data[key] ?? '';
        });
    }

    // ==================== راه‌اندازی ====================

        // ==================== Theme Manager ====================
    const ThemeManager = {
        KEY: 'grow-theme',

        get current() {
            return document.documentElement.getAttribute('data-theme') || 'light';
        },

        get saved() {
            try { return localStorage.getItem(this.KEY); } catch (e) { return null; }
        },

        get prefersDark() {
            return window.matchMedia('(prefers-color-scheme: dark)').matches;
        },

        init() {
            // اعمال تم اولیه (به‌جز اون‌هایی که تو header اعمال شدن)
            const theme = this.saved || (this.prefersDark ? 'dark' : 'light');
            this.apply(theme, false);

            // دکمه‌ی toggle
            const btn = document.getElementById('themeToggle');
            if (btn) {
                btn.addEventListener('click', () => this.toggle());
            }

            // گوش دادن به تغییر تنظیمات سیستم
            try {
                window.matchMedia('(prefers-color-scheme: dark)')
                    .addEventListener('change', (e) => {
                        if (!this.saved) {
                            this.apply(e.matches ? 'dark' : 'light', true);
                        }
                    });
            } catch (e) {}
        },

        apply(theme, save = true) {
            document.documentElement.setAttribute('data-theme', theme);
            if (save) {
                try { localStorage.setItem(this.KEY, theme); } catch (e) {}
            }

            // آپدیت meta theme-color
            const meta = document.querySelector('meta[name="theme-color"]');
            if (meta) meta.setAttribute('content', theme === 'dark' ? '#0B0F14' : '#10B981');

            // آپدیت Chart.js colors اگه وجود داشت
            if (window.Chart && window.GROW_COLORS) {
                Chart.defaults.color = theme === 'dark' ? '#8B949E' : '#6B7280';
                Chart.defaults.borderColor = theme === 'dark' ? '#30363D' : '#E5E7EB';
                document.querySelectorAll('canvas').forEach(canvas => {
                    const chart = Chart.getChart(canvas);
                    if (chart) chart.update('none');
                });
            }
        },

        toggle() {
            const next = this.current === 'dark' ? 'light' : 'dark';
            this.apply(next, true);

            // انیمیشن موج (ripple) از دکمه
            const btn = document.getElementById('themeToggle');
            if (btn) {
                btn.style.transform = 'scale(0.9)';
                setTimeout(() => { btn.style.transform = ''; }, 150);
            }

            // Toast
            const msg = next === 'dark' ? '🌙 حالت تاریک فعال شد' : '☀️ حالت روشن فعال شد';
            toast(msg, 'info');
        }
    };
        document.addEventListener('DOMContentLoaded', () => {
        ThemeManager.init();    
        initTabs();
        initSliders();

        // نمایش فلش مسیج سرور به‌صورت Toast
        if (window.FLASH && window.FLASH.message) {
            toast(window.FLASH.message, window.FLASH.type || 'info');
        }

        console.log('%c🌱 GROW', 'font-size:20px;font-weight:700;color:#10B981', '— Goal · Review · Optimize · Win');
    });

    // ==================== Export به window ====================
        window.GROW = {
        toast,
        openModal,
        closeModal,
        ajax,
        ajaxForm,
        faNum,
        showSkeleton,
        hideSkeleton,
        debounce,
        confirmDialog,
        animateNumber,
        resetForm,
        fillForm,
        CONFIG,
        ThemeManager,     
    };

    // ==================== Command Palette ====================
    function initCommandPalette() {
        const overlay = document.getElementById('commandPalette');
        const input = document.getElementById('commandInput');
        const list = document.getElementById('commandList');
        if (!overlay || !input || !list) return;

        const COMMANDS = [
            { title: 'داشبورد',       url: APP_URL + 'index.php',              icon: 'home' },
            { title: 'برنامه‌ریزی',     url: APP_URL + 'pages/plans.php',       icon: 'calendar' },
            { title: 'هدف‌گذاری',       url: APP_URL + 'pages/goals.php',       icon: 'target' },
            { title: 'چک‌لیست',        url: APP_URL + 'pages/checklists.php',  icon: 'check-square' },
            { title: 'مرور',           url: APP_URL + 'pages/reviews.php',     icon: 'star' },
            { title: 'تحلیل و پیشرفت',  url: APP_URL + 'pages/analytics.php',   icon: 'bar-chart' },
            { title: 'برنامه پیشنهادی', url: APP_URL + 'pages/suggestions.php', icon: 'zap' },
            { title: 'تغییر تم (روشن/تاریک)', action: () => window.GROW.ThemeManager.toggle(), icon: 'moon' },
        ];

        let filtered = [...COMMANDS];
        let activeIndex = 0;

        function render() {
            list.innerHTML = '';
            if (filtered.length === 0) {
                list.innerHTML = '<div style="padding:20px;text-align:center;color:var(--text-3);font-size:13px;">چیزی پیدا نشد</div>';
                return;
            }

            filtered.forEach((cmd, i) => {
                const el = document.createElement('div');
                el.className = 'command-item' + (i === activeIndex ? ' active' : '');
                
                // آیکون‌ها رو ساده نگه می‌داریم
                let iconSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>';
                if (cmd.icon === 'home') iconSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>';
                else if (cmd.icon === 'calendar') iconSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>';
                else if (cmd.icon === 'target') iconSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>';
                else if (cmd.icon === 'check-square') iconSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>';
                else if (cmd.icon === 'star') iconSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';
                else if (cmd.icon === 'bar-chart') iconSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>';
                else if (cmd.icon === 'zap') iconSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>';
                else if (cmd.icon === 'moon') iconSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';

                el.innerHTML = iconSvg + '<span>' + cmd.title + '</span>';
                
                el.addEventListener('click', () => {
                    execute(cmd);
                });
                
                list.appendChild(el);
            });
        }

        function execute(cmd) {
            close();
            if (cmd.action) cmd.action();
            else if (cmd.url) window.location.href = cmd.url;
        }

        function open() {
            overlay.classList.add('open');
            input.value = '';
            filtered = [...COMMANDS];
            activeIndex = 0;
            render();
            setTimeout(() => input.focus(), 50);
        }

        function close() {
            overlay.classList.remove('open');
            input.blur();
        }

        // Search logic
        input.addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            filtered = COMMANDS.filter(c => c.title.toLowerCase().includes(q));
            activeIndex = 0;
            render();
        });

        // Keyboard navigation
        overlay.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') { close(); return; }
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeIndex = (activeIndex + 1) % filtered.length;
                render();
            }
            if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeIndex = (activeIndex - 1 + filtered.length) % filtered.length;
                render();
            }
            if (e.key === 'Enter') {
                e.preventDefault();
                if (filtered[activeIndex]) execute(filtered[activeIndex]);
            }
        });

        // Global shortcut (Ctrl+K or Cmd+K)
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                overlay.classList.contains('open') ? close() : open();
            }
        });

        // Close on backdrop click
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) close();
        });
    }

    // راه‌اندازی در DOMContentLoaded
    document.addEventListener('DOMContentLoaded', initCommandPalette);

})();

