<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtlLayout ?? false ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
        <meta name="user-id" content="{{ Auth::id() }}">
    @endauth

    <!-- Meta Tags -->
    <meta name="description" content="{{ __('messages.app.description') }}">
    <meta name="keywords" content="{{ __('messages.app.keywords') }}">
    <meta name="author" content="{{ __('messages.app.author') }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="SyMarket - Financial Dashboard">
    <meta property="og:description" content="Real-time financial analytics platform">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="SyMarket - Financial Dashboard">
    <meta property="twitter:description" content="Real-time financial analytics platform">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <title>{{ __('messages.app.title') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Laravel Echo for real-time updates (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pusher-js@8.2.0/dist/web/pusher.min.js"></script>
    <script>
        // Initialize Laravel Echo for real-time updates
        // تهيئة Laravel Echo للتحديثات الفورية
        if (typeof Echo !== 'undefined' && typeof Pusher !== 'undefined') {
            window.Echo = new Echo({
                broadcaster: 'pusher',
                key: '{{ config('broadcasting.connections.pusher.key', env('PUSHER_APP_KEY', '')) }}',
                cluster: '{{ config('broadcasting.connections.pusher.options.cluster', env('PUSHER_APP_CLUSTER', 'mt1')) }}',
                forceTLS: true,
                encrypted: true
            });
        }
    </script>
</head>

@php
    $isRtlLayout =
        $isRtlLayout ??
        ($isRtl ??
            (function () {
                $locale = app()->getLocale();
                $rtlLocales = config('app.rtl_locales', ['ar', 'fa', 'he']);

                return in_array($locale, $rtlLocales, true);
            })());
    $currentLocale = $currentLocale ?? app()->getLocale();
    $supportedLocales = $supportedLocales ?? config('app.supported_locales', ['en']);

    if (is_string($supportedLocales)) {
        $supportedLocales = array_filter(array_map('trim', explode(',', $supportedLocales)));
    }

    if (!is_array($supportedLocales) || empty($supportedLocales)) {
        $supportedLocales = ['en'];
    }
@endphp

<body class="min-h-screen bg-[var(--layout-bg)] text-[var(--text-primary)] {{ $isRtlLayout ? 'rtl' : 'ltr' }}">
    @php
        $navLinks =
            isset($navLinks) && is_array($navLinks)
                ? $navLinks
                : [
                    [
                        'route' => 'dashboard',
                        'icon' => 'M3 12l2.293-2.293a1 1 0 011.414 0L9 12l4-4 7 7',
                        'label' => __('messages.nav.dashboard'),
                        'active' => 'dashboard',
                        'badge' => null,
                    ],
                    [
                        'route' => 'dashboard.currencies',
                        'icon' => 'M4 6h16M4 10h16M4 14h16M4 18h16',
                        'label' => __('messages.nav.currencies'),
                        'active' => 'dashboard.currencies',
                    ],
                    [
                        'route' => 'dashboard.stocks',
                        'icon' => 'M4 19h16M4 5h4v14H4zm6 4h4v10h-4zm6-6h4v16h-4z',
                        'label' => __('messages.nav.stocks'),
                        'active' => 'dashboard.stocks',
                    ],
                    [
                        'route' => 'dashboard.cryptos',
                        'icon' => 'M12 3a9 9 0 100 18 9 9 0 000-18zm0 0v18m0-9h9m-9 0H3',
                        'label' => __('messages.nav.cryptos'),
                        'active' => 'dashboard.cryptos',
                    ],
                    [
                        'route' => 'dashboard.metals',
                        'icon' => 'M12 3l8 4v6c0 5-8 8-8 8s-8-3-8-8V7l8-4z',
                        'label' => __('messages.nav.metals'),
                        'active' => 'dashboard.metals',
                    ],
                    [
                        'route' => 'dashboard.analytics',
                        'icon' => 'M4 6h16M4 12h8m-8 6h16',
                        'label' => __('messages.nav.analytics'),
                        'active' => 'dashboard.analytics',
                    ],
                    [
                        'route' => 'dashboard.news',
                        'icon' => 'M4 4h16v16H4zM8 8h8M8 12h8M8 16h4',
                        'label' => __('messages.nav.news'),
                        'active' => 'dashboard.news',
                    ],
                    [
                        'route' => 'alerts.index',
                        'icon' => 'M12 9v2m0 4h.01M5.455 19h13.09L12 4.5 5.455 19z',
                        'label' => __('messages.nav.alerts'),
                        'active' => 'alerts.*',
                    ],
                ];

        $hasAdminNavLink = false;
        foreach ($navLinks as $link) {
            if (($link['route'] ?? null) === 'admin.index') {
                $hasAdminNavLink = true;
                break;
            }
        }

        if (auth()->check() && auth()->user()->isAdmin() && !$hasAdminNavLink) {
            $navLinks[] = [
                'route' => 'admin.index',
                'icon' => 'M4 6h16M4 12h16M4 18h16',
                'label' => __('messages.nav.admin'),
                'active' => 'admin.*',
            ];
        }
    @endphp

    <div id="app-shell" class="relative flex min-h-screen bg-[var(--layout-bg)] transition-colors duration-300">
        <!-- Mobile overlay -->
        <button id="sidebar-backdrop"
            class="fixed inset-0 z-40 bg-neutral-900/70 opacity-0 pointer-events-none transition-opacity duration-300 md:hidden"
            aria-hidden="true"></button>

        <!-- Sidebar -->
        <aside id="app-sidebar"
            class="fixed inset-y-0 left-0 z-50 w-72 transform -translate-x-full md:translate-x-0 bg-[var(--card-bg)]/95 supports-[backdrop-filter]:glass border-r border-[var(--card-border)] shadow-2xl shadow-neutral-900/10 md:shadow-none transition-transform duration-300 ease-out">
            <div class="flex h-20 items-center justify-between px-6">
                <div class="flex items-center gap-3">
                    <span
                        class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-500 text-white text-xl font-semibold shadow-lg shadow-primary-500/30">
                        Sy
                    </span>
                    <div>
                        <p class="text-lg font-semibold text-[var(--text-primary)]">SyMarket</p>
                        <p class="text-xs text-[var(--text-secondary)]">
                            {{ __('messages.app.tagline') ?? 'Smart Financial Hub' }}</p>
                    </div>
                </div>
                <button id="sidebar-close"
                    class="md:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl border border-transparent text-neutral-500 hover:bg-neutral-100 dark:hover:bg-neutral-800 transition-colors duration-200"
                    aria-label="{{ __('messages.general.close') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            @php
                $navLinks = $navLinks ?? [];
            @endphp

            <nav class="mt-6 flex flex-col gap-1 px-4">
                @foreach ($navLinks as $link)
                    @php
                        $isActive = request()->routeIs($link['active']);
                    @endphp
                    <a href="{{ route($link['route']) }}"
                        class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition-all duration-200 {{ $isActive ? 'bg-primary-500/15 text-primary-600 dark:text-primary-300 border border-primary-500/30 shadow-soft' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-primary-500/10 border border-transparent' }}">
                        <span
                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary-500/10 text-primary-600 group-hover:bg-primary-500/20 dark:bg-primary-500/15 dark:text-primary-300">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}" />
                            </svg>
                        </span>
                        <span class="flex-1">{{ $link['label'] }}</span>
                        @isset($link['badge'])
                            <span
                                class="badge bg-success-100 text-success-700 dark:bg-success-500/15 dark:text-success-300">
                                {{ $link['badge'] }}
                            </span>
                        @endisset
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto px-6 py-6">
                <div
                    class="rounded-2xl border border-primary-500/20 bg-primary-500/10 p-4 text-sm text-primary-700 dark:text-primary-200">
                    <p class="font-semibold mb-1">{{ __('messages.dashboard.quick_tour_title') ?? 'Quick Tour' }}</p>
                    <p class="text-xs text-primary-600/80 dark:text-primary-100/70">
                        {{ __('messages.dashboard.quick_tour_description') ?? 'Discover SyMarket capabilities in minutes.' }}
                    </p>
                    <button id="onboarding-trigger"
                        class="mt-3 inline-flex items-center gap-2 rounded-lg bg-primary-500 px-3 py-2 text-xs font-semibold text-white shadow-lg shadow-primary-500/20 hover:bg-primary-600 transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        {{ __('messages.dashboard.quick_tour_cta') ?? 'Start onboarding' }}
                    </button>
                </div>
            </div>
        </aside>

        <!-- Shell content -->
        <div class="flex min-h-screen flex-1 flex-col md:pl-72">
            <!-- Top bar -->
            <header
                class="sticky top-0 z-40 border-b border-[var(--card-border)] bg-[var(--card-bg)]/90 backdrop-blur-xl transition-colors duration-300 supports-[backdrop-filter]:backdrop-saturate-150">
                <div class="flex flex-wrap items-center gap-3 px-4 py-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <button id="sidebar-toggle"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-neutral-200 bg-white text-neutral-500 shadow-sm hover:text-primary-600 hover:border-primary-200 focus:outline-none focus:ring-2 focus:ring-primary-200 dark:border-neutral-700 dark:bg-neutral-900/80 dark:text-neutral-300 dark:hover:text-primary-200 md:hidden"
                            aria-label="{{ __('messages.general.open_menu') }}" aria-expanded="false">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <div class="relative hidden lg:block">
                            <label for="global-search" class="sr-only">{{ __('messages.general.search') }}</label>
                            <div
                                class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-neutral-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35M18 11.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                                </svg>
                            </div>
                            <input id="global-search" name="global-search" type="search" autocomplete="off"
                                placeholder="{{ __('messages.general.search_placeholder') ?? 'Search assets, news, alerts…' }}"
                                class="peer w-72 rounded-2xl border border-neutral-200 bg-white px-12 py-3 text-sm font-medium text-[var(--text-primary)] shadow-inner shadow-neutral-900/5 focus:border-primary-400 focus:outline-none focus:ring-4 focus:ring-primary-100 dark:border-neutral-700 dark:bg-neutral-900/80 dark:text-neutral-100 dark:placeholder-neutral-500 dark:focus:border-primary-400 dark:focus:ring-primary-500/20" />
                            <div id="global-search-results"
                                class="absolute inset-x-0 top-full z-20 mt-2 hidden rounded-2xl border border-[var(--card-border)] bg-[var(--card-bg)] shadow-2xl shadow-neutral-900/20">
                                <div class="px-4 py-6 text-center text-sm text-[var(--text-secondary)]">
                                    {{ __('messages.general.search_no_results') ?? 'Start typing to explore SyMarket data.' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ml-auto flex items-center gap-2 sm:gap-3">
                        <button id="theme-toggle"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-neutral-200 bg-white text-neutral-500 shadow-sm transition-all hover:text-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-200 dark:border-neutral-700 dark:bg-neutral-900/80 dark:text-neutral-300 dark:hover:text-primary-200"
                            aria-label="{{ __('messages.general.toggle_theme') ?? 'Toggle theme' }}">
                            <span class="theme-toggle-icon pointer-events-none" data-theme-icon="light">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414m0-12.728l1.414 1.414m11.314 11.314l1.414 1.414M12 8a4 4 0 100 8 4 4 0 000-8z" />
                                </svg>
                            </span>
                            <span class="theme-toggle-icon hidden pointer-events-none" data-theme-icon="dark">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 12.79A9 9 0 1111.21 3a7 7 0 1010 9.79z" />
                                </svg>
                            </span>
                        </button>

                        <form method="POST" action="{{ route('locale.switch') }}"
                            class="flex items-center rounded-xl border border-neutral-200 bg-white px-3 shadow-sm transition focus-within:ring-2 focus-within:ring-primary-200 dark:border-neutral-700 dark:bg-neutral-900/80">
                            @csrf
                            <input type="hidden" name="redirect" value="{{ url()->full() }}">
                            <label for="language-switcher" class="sr-only">{{ __('messages.nav.language') }}</label>
                            @php
                                $supportedLocales = $supportedLocales ?? config('app.supported_locales', ['en']);

                                if (!isset($currentLocale)) {
                                    $currentLocale = app()->getLocale();
                                }

                                if (is_string($supportedLocales ?? null)) {
                                    $supportedLocales = array_filter(
                                        array_map('trim', explode(',', $supportedLocales)),
                                    );
                                }

                                if (!is_array($supportedLocales ?? null) || empty($supportedLocales)) {
                                    $supportedLocales = ['en'];
                                }
                            @endphp
                            <select id="language-switcher" name="locale"
                                class="w-24 appearance-none bg-transparent py-2 text-sm font-semibold text-[var(--text-primary)] focus:outline-none dark:text-neutral-100"
                                onchange="this.form.submit()">
                                @foreach ($supportedLocales as $locale)
                                    <option value="{{ $locale }}" @selected($locale === $currentLocale)>
                                        {{ strtoupper($locale) }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="ml-2 text-neutral-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 10l5 5 5-5" />
                                </svg>
                            </span>
                        </form>

                        @auth
                            <div class="relative">
                                <button id="notifications-btn"
                                    class="relative inline-flex h-11 w-11 items-center justify-center rounded-xl border border-neutral-200 bg-white text-neutral-500 shadow-sm transition hover:text-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-200 dark:border-neutral-700 dark:bg-neutral-900/80 dark:text-neutral-300 dark:hover:text-primary-200"
                                    aria-haspopup="true" aria-expanded="false">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    <span id="notification-badge"
                                        class="absolute -top-1 -right-1 hidden min-w-[1.4rem] min-h-[1.4rem] rounded-full bg-danger-500 px-1.5 text-xs font-semibold text-white shadow-lg shadow-danger-500/30"></span>
                                </button>
                                <div id="notifications-panel"
                                    class="absolute right-0 mt-3 hidden w-80 origin-top-right rounded-2xl border border-[var(--card-border)] bg-[var(--card-bg)] p-3 text-sm shadow-2xl shadow-neutral-900/25">
                                    <div class="flex items-center justify-between pb-3">
                                        <h3 class="text-sm font-semibold text-[var(--text-primary)]">
                                            {{ __('messages.dashboard.notifications') ?? 'Notifications' }}</h3>
                                        <button class="text-xs font-medium text-primary-500 hover:text-primary-600">
                                            {{ __('messages.general.mark_all_read') ?? 'Mark all read' }}
                                        </button>
                                    </div>
                                    <div id="notifications-list" data-empty="true"
                                        class="max-h-72 space-y-2 overflow-y-auto pr-1">
                                        <div
                                            class="rounded-xl border border-dashed border-[var(--card-border)] px-4 py-6 text-center text-sm text-[var(--text-secondary)]">
                                            {{ __('messages.general.no_notifications') ?? 'No alerts yet — stay tuned!' }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="hidden sm:flex items-center gap-3 rounded-2xl border border-neutral-200 bg-white px-3 py-2 shadow-sm dark:border-neutral-700 dark:bg-neutral-900/80">
                                <div
                                    class="relative flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl bg-primary-500/10 text-primary-500">
                                    <span
                                        class="text-sm font-semibold uppercase">{{ \Illuminate\Support\Str::of(Auth::user()->name)->substr(0, 2) }}</span>
                                    <span
                                        class="absolute -bottom-1 -right-1 h-3 w-3 rounded-full border-2 border-white bg-success-500 dark:border-neutral-900"></span>
                                </div>
                                <div class="leading-tight">
                                    <p class="text-sm font-semibold text-[var(--text-primary)]">{{ Auth::user()->name }}
                                    </p>
                                    <p class="text-xs text-[var(--text-secondary)]">{{ Auth::user()->email }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="inline-flex h-9 items-center rounded-xl bg-danger-500/10 px-3 text-xs font-semibold text-danger-600 hover:bg-danger-500/20 dark:text-danger-300">
                                        {{ __('messages.nav.logout') }}
                                    </button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}"
                                class="inline-flex items-center rounded-xl border border-primary-200 bg-primary-500/10 px-4 py-2 text-sm font-semibold text-primary-600 hover:bg-primary-500/20 dark:border-primary-500/20 dark:text-primary-300">
                                {{ __('messages.nav.login') }}
                            </a>
                        @endauth
                    </div>
                </div>

                <div
                    class="border-t border-[var(--card-border)] px-4 py-2 text-xs text-[var(--text-secondary)] sm:hidden">
                    <div class="flex items-center justify-between">
                        <button id="mobile-search-trigger"
                            class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-[var(--text-secondary)] hover:bg-primary-500/10">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35M18 11.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                            </svg>
                            {{ __('messages.general.search') }}
                        </button>

                        @auth
                            <a href="{{ route('alerts.index') }}"
                                class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-[var(--text-secondary)] hover:bg-warning-500/10">
                                <svg class="h-4 w-4 text-warning-500" fill="none" stroke="currentColor"
                                    stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v2m0 4h.01M5.455 19h13.09L12 4.5 5.455 19z" />
                                </svg>
                                {{ __('messages.nav.alerts') }}
                            </a>
                        @endauth
                    </div>
                </div>
            </header>

            <main class="relative flex-1 pb-16">
                <div id="toast-root"
                    class="pointer-events-none fixed bottom-6 right-6 z-50 flex max-w-sm flex-col gap-3"></div>

                <div id="session-toast" class="hidden">
                    @if (session('success'))
                        <div class="session-toast-data" data-variant="success"
                            data-message="{{ session('success') }}"></div>
                    @endif
                    @if (session('error'))
                        <div class="session-toast-data" data-variant="error" data-message="{{ session('error') }}">
                        </div>
                    @endif
                </div>

                <div class="px-4 py-6 sm:px-6 lg:px-10">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Onboarding Modal -->
    <div id="onboarding-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-neutral-900/70 px-4 backdrop-blur">
        <div
            class="w-full max-w-3xl rounded-3xl border border-[var(--card-border)] bg-[var(--card-bg)] p-6 shadow-2xl">
            <div class="flex items-start justify-between">
                <div>
                    <p class="badge bg-primary-500/10 text-primary-600 dark:bg-primary-500/15 dark:text-primary-200">
                        {{ __('messages.general.welcome') ?? 'Welcome to SyMarket' }}</p>
                    <h2 class="mt-3 text-2xl font-bold text-[var(--text-primary)]">
                        {{ __('messages.dashboard.onboarding_title') ?? 'Your personalized investment cockpit' }}</h2>
                    <p class="mt-2 max-w-xl text-sm text-[var(--text-secondary)]">
                        {{ __('messages.dashboard.onboarding_subtitle') ?? 'Set up alerts, customize your dashboard, and explore live analytics in minutes.' }}
                    </p>
                </div>
                <button id="onboarding-close"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-neutral-200 text-neutral-400 hover:text-primary-500 dark:border-neutral-700"
                    aria-label="{{ __('messages.general.close') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <div class="card p-4">
                    <div class="flex items-center gap-3">
                        <span
                            class="badge bg-primary-500/10 text-primary-600 dark:bg-primary-500/15 dark:text-primary-200">1</span>
                        <p class="text-sm font-semibold text-[var(--text-primary)]">
                            {{ __('messages.dashboard.onboarding_step_dashboard') ?? 'Tailor your dashboard widgets' }}
                        </p>
                    </div>
                    <p class="mt-3 text-xs text-[var(--text-secondary)]">
                        {{ __('messages.dashboard.onboarding_step_dashboard_hint') ?? 'Choose asset classes and KPIs that matter most.' }}
                    </p>
                </div>
                <div class="card p-4">
                    <div class="flex items-center gap-3">
                        <span
                            class="badge bg-success-500/10 text-success-600 dark:bg-success-500/15 dark:text-success-200">2</span>
                        <p class="text-sm font-semibold text-[var(--text-primary)]">
                            {{ __('messages.dashboard.onboarding_step_alerts') ?? 'Activate intelligent price alerts' }}
                        </p>
                    </div>
                    <p class="mt-3 text-xs text-[var(--text-secondary)]">
                        {{ __('messages.dashboard.onboarding_step_alerts_hint') ?? 'Receive instant push updates when markets move.' }}
                    </p>
                </div>
                <div class="card p-4">
                    <div class="flex items-center gap-3">
                        <span
                            class="badge bg-warning-500/10 text-warning-600 dark:bg-warning-500/15 dark:text-warning-200">3</span>
                        <p class="text-sm font-semibold text-[var(--text-primary)]">
                            {{ __('messages.dashboard.onboarding_step_settings') ?? 'Personalize language & theme' }}
                        </p>
                    </div>
                    <p class="mt-3 text-xs text-[var(--text-secondary)]">
                        {{ __('messages.dashboard.onboarding_step_settings_hint') ?? 'Switch language, choose light or dark mode, and set preferences.' }}
                    </p>
                </div>
            </div>
            <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2 text-xs text-[var(--text-secondary)]">
                    <input id="onboarding-dont-show" type="checkbox"
                        class="h-4 w-4 rounded border-neutral-300 text-primary-500 focus:ring-primary-400 dark:border-neutral-600 dark:bg-neutral-900">
                    <label for="onboarding-dont-show" class="cursor-pointer">
                        {{ __('messages.dashboard.onboarding_dismiss') ?? "Don't show this coach again" }}
                    </label>
                </div>
                <div class="flex items-center gap-3">
                    <button id="onboarding-skip"
                        class="rounded-xl border border-neutral-200 px-4 py-2 text-xs font-semibold text-[var(--text-secondary)] hover:border-primary-300 hover:text-primary-500 dark:border-neutral-700">
                        {{ __('messages.general.skip') ?? 'Skip tour' }}
                    </button>
                    <button id="onboarding-start"
                        class="rounded-xl bg-primary-500 px-5 py-2 text-xs font-semibold text-white shadow-lg shadow-primary-500/25 hover:bg-primary-600">
                        {{ __('messages.general.start') ?? 'Start guided tour' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')

    @auth
        @vite('resources/js/notifications.js')
    @endauth
</body>

</html>
