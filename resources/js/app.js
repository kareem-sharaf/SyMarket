import './bootstrap';

const APP_STORAGE_KEY = 'symarket';
const THEME_KEY = `${APP_STORAGE_KEY}:theme`;
const ONBOARDING_KEY = `${APP_STORAGE_KEY}:onboarding`;

const getSystemPrefersDark = () =>
    window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;

const applyThemeClass = (theme) => {
    const root = document.documentElement;
    if (theme === 'dark') {
        root.classList.add('dark');
    } else {
        root.classList.remove('dark');
    }
    root.setAttribute('data-theme', theme);
};

const resolveInitialTheme = () => {
    const stored = localStorage.getItem(THEME_KEY);
    if (stored === 'light' || stored === 'dark') {
        return stored;
    }
    return getSystemPrefersDark() ? 'dark' : 'light';
};

const createToast = (message, { variant = 'info', timeout = 4200 } = {}) => {
    const root = document.getElementById('toast-root');
    if (!root || !message) {
        return;
    }

    const variants = {
        info: {
            icon: 'M9 12h6m-3-3v6M12 4.5a7.5 7.5 0 11-7.5 7.5A7.5 7.5 0 0112 4.5z',
            bg: 'bg-primary-500/10 text-primary-700 dark:bg-primary-500/15 dark:text-primary-200',
        },
        success: {
            icon: 'M5 13l4 4L19 7',
            bg: 'bg-success-500/10 text-success-700 dark:bg-success-500/15 dark:text-success-200',
        },
        warning: {
            icon: 'M12 9v2m0 4h.01M4.93 4.93l14.14 14.14',
            bg: 'bg-warning-500/10 text-warning-700 dark:bg-warning-500/15 dark:text-warning-200',
        },
        error: {
            icon: 'M6 18L18 6M6 6l12 12',
            bg: 'bg-danger-500/10 text-danger-600 dark:bg-danger-500/15 dark:text-danger-200',
        },
    };

    const meta = variants[variant] ?? variants.info;
    const toast = document.createElement('div');
    toast.className =
        `pointer-events-auto inline-flex w-full min-w-[16rem] max-w-sm items-start gap-3 rounded-2xl border border-white/10 p-4 shadow-xl shadow-neutral-900/15 ring-1 ring-black/5 backdrop-blur ` +
        meta.bg +
        ` animate-slide-in-right`;

    toast.innerHTML = `
        <span class="inline-flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-white/40 dark:bg-neutral-800/60">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="${meta.icon}" />
            </svg>
        </span>
        <div class="flex-1 text-sm font-medium leading-snug">${message}</div>
        <button type="button" class="inline-flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-lg bg-white/40 text-xs font-bold text-current transition hover:bg-white/60 focus:outline-none focus:ring-2 focus:ring-white/60 dark:bg-neutral-800/60 dark:hover:bg-neutral-700">
            ×
        </button>
    `;

    const removeToast = () => {
        toast.classList.remove('animate-slide-in-right');
        toast.classList.add('animate-fade-out');
        setTimeout(() => toast.remove(), 260);
    };

    toast.querySelector('button')?.addEventListener('click', removeToast);
    root.appendChild(toast);

    setTimeout(removeToast, timeout);
};

const initThemeToggle = () => {
    const toggle = document.getElementById('theme-toggle');
    if (!toggle) {
        return;
    }

    const updateToggleIcon = (theme) => {
        document
            .querySelectorAll('.theme-toggle-icon')
            .forEach((el) => el.classList.toggle('hidden', el.dataset.themeIcon !== theme));
    };

    let currentTheme = resolveInitialTheme();
    applyThemeClass(currentTheme);
    updateToggleIcon(currentTheme);

    toggle.addEventListener('click', () => {
        currentTheme = currentTheme === 'dark' ? 'light' : 'dark';
        localStorage.setItem(THEME_KEY, currentTheme);
        applyThemeClass(currentTheme);
        updateToggleIcon(currentTheme);
    });

    if (window.matchMedia) {
        window
            .matchMedia('(prefers-color-scheme: dark)')
            .addEventListener('change', (event) => {
                const stored = localStorage.getItem(THEME_KEY);
                if (stored) {
                    return;
                }
                const nextTheme = event.matches ? 'dark' : 'light';
                applyThemeClass(nextTheme);
                updateToggleIcon(nextTheme);
            });
    }
};

const initSidebar = () => {
    const sidebar = document.getElementById('app-sidebar');
    const openTrigger = document.getElementById('sidebar-toggle');
    const closeTrigger = document.getElementById('sidebar-close');
    const backdrop = document.getElementById('sidebar-backdrop');

    if (!sidebar || !openTrigger || !backdrop) {
        return;
    }

    const openSidebar = () => {
        sidebar.style.transform = 'translateX(0)';
        sidebar.setAttribute('data-open', 'true');
        backdrop.classList.remove('pointer-events-none');
        backdrop.classList.add('opacity-100');
        backdrop.setAttribute('aria-hidden', 'false');
        openTrigger?.setAttribute('aria-expanded', 'true');
    };

    const closeSidebar = () => {
        sidebar.style.transform = '';
        sidebar.removeAttribute('data-open');
        backdrop.classList.add('pointer-events-none');
        backdrop.classList.remove('opacity-100');
        backdrop.setAttribute('aria-hidden', 'true');
        openTrigger?.setAttribute('aria-expanded', 'false');
    };

    openTrigger.addEventListener('click', openSidebar);
    closeTrigger?.addEventListener('click', closeSidebar);
    backdrop.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebar.getAttribute('data-open') === 'true') {
            closeSidebar();
        }
    });
};

const initNotificationsPanel = () => {
    const toggle = document.getElementById('notifications-btn');
    const panel = document.getElementById('notifications-panel');
    if (!toggle || !panel) {
        return;
    }

    const closePanel = () => panel.classList.add('hidden');

    toggle.addEventListener('click', (event) => {
        event.stopPropagation();
        panel.classList.toggle('hidden');
        const expanded = !panel.classList.contains('hidden');
        toggle.setAttribute('aria-expanded', expanded.toString());
        if (expanded) {
            panel.focus?.();
        }
    });

    document.addEventListener('click', (event) => {
        if (!panel.contains(event.target) && event.target !== toggle) {
            closePanel();
        }
    });
};

const initDashboardTabs = () => {
    const tabs = document.querySelectorAll('[data-dashboard-tab]');
    const panels = document.querySelectorAll('[data-dashboard-panel]');
    if (!tabs.length || !panels.length) {
        return;
    }

    const setActiveTab = (targetTab) => {
        tabs.forEach((tab) => {
            const isActive = tab.dataset.dashboardTab === targetTab;
            tab.dataset.active = isActive ? 'true' : 'false';
            tab.classList.toggle('bg-primary-500/10', isActive);
            tab.classList.toggle('text-primary-600', isActive);
            tab.classList.toggle('ring-2', isActive);
            tab.classList.toggle('ring-primary-500/30', isActive);
        });

        panels.forEach((panel) => {
            panel.classList.toggle('hidden', panel.dataset.dashboardPanel !== targetTab);
        });
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => setActiveTab(tab.dataset.dashboardTab));
    });

    const firstActive = [...tabs].find((tab) => tab.dataset.active === 'true');
    setActiveTab(firstActive?.dataset.dashboardTab ?? tabs[0].dataset.dashboardTab);
};

const initSessionToasts = () => {
    const container = document.getElementById('session-toast');
    if (!container) {
        return;
    }
    container.querySelectorAll('.session-toast-data').forEach((entry) => {
        const variant = entry.dataset.variant ?? 'info';
        const message = entry.dataset.message;
        if (message) {
            createToast(message, { variant });
        }
    });
};

const initOnboarding = () => {
    const modal = document.getElementById('onboarding-modal');
    const trigger = document.getElementById('onboarding-trigger');
    const closeBtn = document.getElementById('onboarding-close');
    const skipBtn = document.getElementById('onboarding-skip');
    const startBtn = document.getElementById('onboarding-start');
    const dontShow = document.getElementById('onboarding-dont-show');

    if (!modal || !trigger) {
        return;
    }

    const hideModal = ({ persist = false } = {}) => {
        modal.classList.add('hidden');
        if (persist || dontShow?.checked) {
            localStorage.setItem(ONBOARDING_KEY, 'dismissed');
        }
    };

    const showModal = () => {
        if (localStorage.getItem(ONBOARDING_KEY) === 'dismissed') {
            return;
        }
        modal.classList.remove('hidden');
    };

    trigger.addEventListener('click', showModal);
    closeBtn?.addEventListener('click', () => hideModal());
    skipBtn?.addEventListener('click', () => hideModal({ persist: true }));
    startBtn?.addEventListener('click', () => {
        hideModal({ persist: true });
        createToast('✨ Guided tour coming soon.', {
            variant: 'info',
        });
    });

    setTimeout(showModal, 1500);
};

const initGlobalSearch = () => {
    const search = document.getElementById('global-search');
    const resultBox = document.getElementById('global-search-results');
    const mobileTrigger = document.getElementById('mobile-search-trigger');

    if (!search) {
        return;
    }

    const results = [
        { label: 'AAPL — Apple Stock', href: '/dashboard/stocks?symbol=AAPL', icon: '📈' },
        { label: 'BTC — Bitcoin', href: '/dashboard/cryptos?symbol=BTC', icon: '🪙' },
        { label: 'UniRate Converter', href: '/unirate/converter', icon: '🔁' },
        { label: 'Financial News', href: '/dashboard/news', icon: '📰' },
    ];

    const renderResults = (query) => {
        if (!resultBox) {
            return;
        }
        const filtered = results.filter((item) =>
            item.label.toLowerCase().includes(query.trim().toLowerCase()),
        );
        if (!query || filtered.length === 0) {
            resultBox.classList.add('hidden');
            return;
        }

        resultBox.innerHTML = filtered
            .map(
                (item) => `
                <a href="${item.href}" class="flex items-center gap-3 px-4 py-3 text-sm text-[var(--text-primary)] hover:bg-primary-500/10">
                    <span class="text-lg">${item.icon}</span>
                    ${item.label}
                </a>
            `,
            )
            .join('');
        resultBox.classList.remove('hidden');
    };

    search.addEventListener('focus', () => {
        if (search.value.length > 1) {
            renderResults(search.value);
        }
    });

    search.addEventListener('input', () => renderResults(search.value));

    document.addEventListener('click', (event) => {
        if (!resultBox || event.target === search || resultBox.contains(event.target)) {
            return;
        }
        resultBox.classList.add('hidden');
    });

    mobileTrigger?.addEventListener('click', () => {
        search.focus();
        createToast('Start typing to discover assets, news, and tools.', {
            variant: 'info',
            timeout: 5000,
        });
    });
};

const initAccessibilityShortcuts = () => {
    document.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            document.getElementById('global-search')?.focus();
        }
    });
};

const init = () => {
    initThemeToggle();
    initSidebar();
    initNotificationsPanel();
    initDashboardTabs();
    initSessionToasts();
    initOnboarding();
    initGlobalSearch();
    initAccessibilityShortcuts();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
} else {
    init();
}

window.SyMarketUI = {
    createToast,
};
