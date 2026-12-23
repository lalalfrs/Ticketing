<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name', 'ERP Internal') }}</title>

        <link rel="icon" type="image/png" href="{{ asset('images/mnc-logo.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=lexend:400,500,600&display=swap" rel="stylesheet" />

        <script>
            (function () {
                try {
                    var saved = localStorage.getItem('erp_theme');
                    var isDark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
                    document.documentElement.classList.toggle('dark', isDark);
                } catch (e) {}
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    @php
        $moduleLabels = [
            'dashboard' => 'Dashboard Utama',
            'tiket-tracking' => 'Ticket Tracking',
            'activity-logs' => 'Activity Logs',
            'history-ticket' => 'History Ticket',
            'notifikasi' => 'Notifikasi',
            'jadwal' => 'Jadwal Perkuliahan',
            'input-rps' => 'Input RPS',
            'kelola-materi' => 'Kelola Materi & Presensi',
            'input-nilai' => 'Input Nilai',
            'forum-perkuliahan' => 'Forum Perkuliahan',
            'laporan-bkd' => 'Generate Laporan BKD',
            'review-krs' => 'Review & Approve KRS',
            'tiket-layanan' => 'Ticket Layanan Mahasiswa',
            'transkrip' => 'Lihat Transkrip Mahasiswa',
            'data-mahasiswa' => 'Data Mahasiswa',
            'pengumuman' => 'Pengumuman & Informasi Akademik',
        ];
        $requestedModule = request()->query('modul', 'dashboard');
        $initialActiveMenu = request()->routeIs('dashboard', 'dewan.dashboard')
            ? (array_key_exists($requestedModule, $moduleLabels) ? $requestedModule : 'dashboard')
            : '';
        $initialActiveLabel = $moduleLabels[$initialActiveMenu] ?? 'Dashboard Utama';
        $mobileBadgeTotal = (int) (($sidebarBadges['approvals'] ?? 0) + ($sidebarBadges['notifications'] ?? 0));
        $mobileBadgeDisplay = $mobileBadgeTotal > 99 ? '99+' : (string) $mobileBadgeTotal;
    @endphp
    <body
        class="font-sans text-slate-900 antialiased bg-ws-light-canvas dark:bg-ws-canvas dark:text-slate-100"
        x-data="{
            sidebarOpen: true,
            mobileDrawerOpen: false,
            userMenuOpen: false,
            isDashboardPage: @js(request()->routeIs('dashboard')),
            dashboardBaseUrl: @js(route('dashboard')),
            activeMenu: @js($initialActiveMenu),
            activeFeatureLabel: @js($initialActiveLabel),
            scheduleState: 'empty',
            openGroups: { perkuliahan: true, layanan: false, beasiswa: false, skripsi: false },
            dark: document.documentElement.classList.contains('dark'),
            flying: false,
            toggleTheme() {
                this.flying = true;
                this.dark = !this.dark;
                document.documentElement.classList.toggle('dark', this.dark);
                try { localStorage.setItem('erp_theme', this.dark ? 'dark' : 'light'); } catch (e) {}
                setTimeout(() => { this.flying = false; }, 560);
            },
            toggleSidebar() {
                if (window.innerWidth < 1024) {
                    this.mobileDrawerOpen = !this.mobileDrawerOpen;
                } else {
                    this.sidebarOpen = !this.sidebarOpen;
                }
            },
            selectFeature(key, label) {
                if (!this.isDashboardPage) {
                    window.location.href = key === 'dashboard'
                        ? this.dashboardBaseUrl
                        : this.dashboardBaseUrl + '?modul=' + encodeURIComponent(key);
                    return;
                }
                this.activeMenu = key;
                this.activeFeatureLabel = label;
                if (window.innerWidth < 1024) {
                    this.mobileDrawerOpen = false;
                }
            },
            toggleGroup(group) {
                if (!this.sidebarOpen && window.innerWidth >= 1024) {
                    this.sidebarOpen = true;
                }
                this.openGroups[group] = !this.openGroups[group];
            }
        }"
        x-on:keydown.escape.window="mobileDrawerOpen = false; userMenuOpen = false"
        x-bind:class="{ 'overflow-hidden lg:overflow-auto': mobileDrawerOpen }"
    >
        <div class="flex min-h-dvh">
            @include('layouts.navigation')

            <div class="flex min-w-0 flex-1 flex-col">
                {{-- Minimalist Top Navbar: Website Title + Dark/Light Mode Toggle only --}}
                <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-ws-light-border bg-white/85 px-4 backdrop-blur sm:px-6 lg:px-8 dark:border-ws-border dark:bg-ws-canvas/85">
                    <div class="flex min-w-0 items-center gap-3">
                        <button
                            type="button"
                            x-on:click="toggleSidebar()"
                            x-bind:aria-expanded="(window.innerWidth < 1024 ? mobileDrawerOpen : sidebarOpen).toString()"
                            aria-controls="erp-sidebar"
                            aria-label="{{ $mobileBadgeTotal > 0 ? 'Buka atau tutup menu sidebar ('.$mobileBadgeTotal.' pemberitahuan menunggu)' : 'Buka atau tutup menu sidebar' }}"
                            class="btn-interactive relative inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue lg:hidden dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            @if ($mobileBadgeTotal > 0)
                                <span
                                    aria-hidden="true"
                                    class="pointer-events-none absolute right-0.5 top-0.5 inline-flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-rose-700 px-1 font-mono text-[10px] font-bold leading-none tabular-nums text-white ring-2 ring-white dark:bg-rose-500 dark:text-slate-950 dark:ring-ws-canvas"
                                >
                                    {{ $mobileBadgeDisplay }}
                                </span>
                            @endif
                        </button>

                        <a
                            href="{{ route('dashboard') }}"
                            class="btn-interactive flex min-w-0 items-center gap-2 rounded-ws-md py-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                        >
                            <span class="truncate text-base font-semibold tracking-tight text-mnc-navy sm:hidden dark:text-slate-100">
                                Portal ERP MNCU
                            </span>
                            <span class="hidden truncate text-lg font-semibold tracking-tight text-mnc-navy sm:inline dark:text-slate-100">
                                Portal ERP Internal MNC University
                            </span>
                        </a>
                    </div>

                    <div class="flex shrink-0 items-center">
                        <x-theme-toggle />
                    </div>
                </header>

                @isset($header)
                    <div class="mx-auto w-full max-w-[1440px] px-4 pt-6 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                @endisset

                <main class="mx-auto w-full max-w-[1440px] flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    @if (session()->has('db_warning'))
                        <x-database-warning-alert class="mb-5" />
                    @endif

                    {{ $slot }}
                </main>

                <footer class="mt-auto border-t border-ws-light-border bg-white px-6 py-4 text-center text-xs text-slate-500 dark:border-ws-border dark:bg-ws-canvas dark:text-slate-400">
                    {{ date('Y') }} &copy; Hak Cipta MNC University.
                </footer>
            </div>
        </div>
    </body>
</html>
