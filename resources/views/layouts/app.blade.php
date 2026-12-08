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

        @php
            $isStaffWorkspace = Auth::user()?->isStaff();
            $breadcrumbLabel = $title ?? 'Dashboard';
        @endphp

        <script>
            (function () {
                try {
                    var saved = localStorage.getItem('erp_theme');
                    var defaultDark = @js((bool) $isStaffWorkspace) ? true : window.matchMedia('(prefers-color-scheme: dark)').matches;
                    var isDark = saved ? saved === 'dark' : defaultDark;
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
    @endphp
    <body
        class="{{ $isStaffWorkspace ? 'font-sans text-slate-900 antialiased bg-ws-light-canvas dark:bg-ws-canvas dark:text-slate-100' : 'font-sans text-ink antialiased bg-subtle dark:bg-slate-950 dark:text-slate-100' }}"
        x-data="{
            sidebarOpen: true,
            mobileDrawerOpen: false,
            userMenuOpen: false,
            isDashboardPage: @js(request()->routeIs('dashboard')),
            dashboardBaseUrl: @js(route('dashboard')),
            quickSearch: @js(trim((string) request()->query('q', ''))),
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
            focusQuickSearch() {
                if (this.$refs.quickSearchInput) {
                    this.$refs.quickSearchInput.focus();
                    this.$refs.quickSearchInput.select();
                }
            },
            handleQuickSearchInput() {
                if (this.isDashboardPage) {
                    window.dispatchEvent(new CustomEvent('staff-ticket-search', { detail: this.quickSearch }));
                }
            },
            submitQuickSearch() {
                if (this.isDashboardPage) {
                    window.dispatchEvent(new CustomEvent('staff-ticket-search', { detail: this.quickSearch }));
                    return;
                }
                const target = this.quickSearch.trim()
                    ? this.dashboardBaseUrl + '?q=' + encodeURIComponent(this.quickSearch.trim())
                    : this.dashboardBaseUrl;
                window.location.href = target;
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
        x-on:keydown.meta.k.window.prevent="focusQuickSearch()"
        x-on:keydown.ctrl.k.window.prevent="focusQuickSearch()"
        x-on:staff-ticket-search-sync.window="quickSearch = $event.detail"
        x-bind:class="{ 'overflow-hidden lg:overflow-auto': mobileDrawerOpen }"
    >
        <div class="flex min-h-dvh">
            @include('layouts.navigation')

            <div class="flex min-w-0 flex-1 flex-col">
                @if ($isStaffWorkspace)
                    {{-- Flat full-width sticky Top Navigation Bar with MNC blue-tinted slate surfaces --}}
                    <header class="sticky top-0 z-30 flex h-14 items-center justify-between gap-3 border-b border-ws-light-border bg-white/85 px-4 backdrop-blur sm:px-6 dark:border-ws-border dark:bg-ws-canvas/85">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <button
                                type="button"
                                x-on:click="toggleSidebar()"
                                x-bind:aria-expanded="(window.innerWidth < 1024 ? mobileDrawerOpen : sidebarOpen).toString()"
                                aria-controls="erp-sidebar"
                                aria-label="Buka atau tutup menu sidebar"
                                class="btn-interactive inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-ws-md text-slate-600 hover:bg-ws-light-hover hover:text-mnc-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue lg:hidden dark:text-slate-300 dark:hover:bg-ws-hover dark:hover:text-sky-300 dark:focus-visible:ring-sky-400"
                            >
                                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>

                            <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-1.5 text-sm">
                                <a
                                    href="{{ route('dashboard') }}"
                                    class="shrink-0 text-slate-500 transition-colors hover:text-mnc-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-slate-400 dark:hover:text-sky-300 dark:focus-visible:ring-sky-400"
                                >
                                    Portal ERP
                                </a>
                                <span aria-hidden="true" class="text-slate-400 dark:text-slate-600">/</span>
                                <span class="truncate font-medium text-slate-900 dark:text-slate-100">
                                    {{ $breadcrumbLabel }}
                                </span>
                            </nav>
                        </div>

                        <div class="flex items-center gap-2 sm:gap-2.5">
                            {{-- Compact Quick Search with Cmd+K badge --}}
                            <form
                                x-on:submit.prevent="submitQuickSearch()"
                                class="relative hidden sm:block"
                                role="search"
                            >
                                <label for="topbar-ticket-search" class="sr-only">Cari nomor atau subjek ticket</label>
                                <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-2.5 flex items-center text-slate-500 dark:text-slate-400">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="11" cy="11" r="7" />
                                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                                    </svg>
                                </span>
                                <input
                                    id="topbar-ticket-search"
                                    x-ref="quickSearchInput"
                                    type="search"
                                    x-model="quickSearch"
                                    x-on:input="handleQuickSearchInput()"
                                    autocomplete="off"
                                    placeholder="Cari nomor atau subjek ticket..."
                                    class="h-8 w-52 rounded-ws-md border border-ws-light-border bg-ws-light-canvas pl-8 pr-11 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-1 focus:ring-mnc-blue md:w-64 lg:w-72 dark:border-ws-border dark:bg-ws-surface dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                                />
                                <kbd
                                    aria-hidden="true"
                                    class="pointer-events-none absolute inset-y-1 right-1.5 inline-flex items-center rounded border border-ws-light-border bg-white px-1.5 font-mono text-[10px] font-medium text-slate-500 dark:border-ws-border dark:bg-ws-hover dark:text-slate-300"
                                >
                                    ⌘K
                                </kbd>
                            </form>

                            {{-- Compact Flat Theme Toggle --}}
                            <button
                                type="button"
                                role="switch"
                                x-on:click="toggleTheme()"
                                x-bind:aria-checked="dark.toString()"
                                x-bind:aria-label="dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                                title="Ubah tema"
                                class="btn-interactive inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-ws-md border border-ws-light-border bg-white text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                            >
                                <svg x-show="dark" x-cloak aria-hidden="true" class="h-4 w-4 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="4" />
                                    <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41" />
                                </svg>
                                <svg x-show="!dark" aria-hidden="true" class="h-4 w-4 text-mnc-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79Z" />
                                </svg>
                            </button>

                            {{-- Compact User Profile Pill & Dropdown --}}
                            <div class="relative" x-on:click.outside="userMenuOpen = false">
                                <button
                                    type="button"
                                    x-on:click="userMenuOpen = !userMenuOpen"
                                    aria-haspopup="menu"
                                    x-bind:aria-expanded="userMenuOpen.toString()"
                                    aria-label="Menu akun {{ Auth::user()->name }}"
                                    class="btn-interactive inline-flex h-9 items-center gap-2 rounded-ws-md border border-ws-light-border bg-white px-2.5 text-xs text-slate-800 hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-slate-200 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                                >
                                    <span
                                        aria-hidden="true"
                                        class="flex h-6 w-6 shrink-0 items-center justify-center rounded bg-mnc-navy text-[10px] font-semibold text-white dark:bg-[#1D4ED8]/35 dark:text-sky-200"
                                    >
                                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                    </span>
                                    <span class="hidden max-w-[200px] truncate md:inline">
                                        <span class="font-medium text-slate-900 dark:text-slate-100">{{ Auth::user()->name }}</span>
                                        <span class="mx-1 text-slate-400 dark:text-slate-600">·</span>
                                        <span class="font-mono text-slate-500 dark:text-slate-400">ID: {{ strtoupper(Auth::user()->username ?? 'USER') }}</span>
                                    </span>
                                    <svg
                                        aria-hidden="true"
                                        class="hidden h-3.5 w-3.5 text-slate-500 transition-transform duration-150 md:block dark:text-slate-400"
                                        x-bind:class="{ 'rotate-180': userMenuOpen }"
                                        viewBox="0 0 20 20"
                                        fill="currentColor"
                                    >
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>

                                <div
                                    x-show="userMenuOpen"
                                    x-cloak
                                    role="menu"
                                    class="absolute right-0 mt-1.5 w-56 overflow-hidden rounded-ws-lg border border-ws-light-border bg-white dark:border-ws-border dark:bg-ws-surface"
                                >
                                    <div class="border-b border-ws-light-border px-3.5 py-2.5 dark:border-ws-border">
                                        <p class="truncate text-sm font-medium text-slate-900 dark:text-slate-100">{{ Auth::user()->name }}</p>
                                        <p class="truncate font-mono text-xs text-slate-500 dark:text-slate-400">ID: {{ strtoupper(Auth::user()->username ?? 'USER') }}</p>
                                    </div>

                                    <div class="p-1">
                                        <a
                                            href="{{ route('profile.show') }}"
                                            role="menuitem"
                                            class="btn-interactive flex min-h-[36px] items-center gap-2.5 rounded-ws-md px-2.5 py-1.5 text-sm text-slate-700 hover:bg-ws-light-hover hover:text-mnc-navy dark:text-slate-300 dark:hover:bg-ws-hover dark:hover:text-sky-200"
                                        >
                                            <span>Detail Profil</span>
                                        </a>
                                        <a
                                            href="{{ route('profile.edit') }}"
                                            role="menuitem"
                                            class="btn-interactive flex min-h-[36px] items-center gap-2.5 rounded-ws-md px-2.5 py-1.5 text-sm text-slate-700 hover:bg-ws-light-hover hover:text-mnc-navy dark:text-slate-300 dark:hover:bg-ws-hover dark:hover:text-sky-200"
                                        >
                                            <span>Edit Profil</span>
                                        </a>
                                        <a
                                            href="{{ route('profile.edit') }}#update-password"
                                            role="menuitem"
                                            class="btn-interactive flex min-h-[36px] items-center gap-2.5 rounded-ws-md px-2.5 py-1.5 text-sm text-slate-700 hover:bg-ws-light-hover hover:text-mnc-navy dark:text-slate-300 dark:hover:bg-ws-hover dark:hover:text-sky-200"
                                        >
                                            <span>Ubah Kata Sandi</span>
                                        </a>
                                    </div>

                                    <div class="border-t border-ws-light-border p-1 dark:border-ws-border">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button
                                                type="submit"
                                                role="menuitem"
                                                class="btn-interactive flex min-h-[36px] w-full items-center gap-2.5 rounded-ws-md px-2.5 py-1.5 text-left text-sm font-medium text-rose-700 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/50"
                                            >
                                                <span>Keluar</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </header>

                    @isset($header)
                        <div class="mx-auto w-full max-w-7xl px-4 pt-6 sm:px-6">
                            {{ $header }}
                        </div>
                    @endisset

                    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6">
                        {{ $slot }}
                    </main>

                    <footer class="mt-auto border-t border-ws-light-border bg-white px-6 py-4 text-center text-xs text-slate-500 dark:border-ws-border dark:bg-ws-canvas dark:text-slate-400">
                        {{ date('Y') }} &copy; Hak Cipta MNC University.
                    </footer>
                @else
                {{-- Floating Navbar per spesifikasi-desain-ui.md section 4 with institutional gold top accent --}}
                <header class="sticky top-3 z-30 mx-3 mt-3 md:mx-6 lg:top-4 lg:mx-6 lg:mt-4">
                    <div class="flex h-14 items-center justify-between rounded-md border border-line border-t-[3px] border-t-amber-400 bg-white px-4 shadow-md lg:h-[70px] lg:px-7 dark:border-slate-800 dark:bg-slate-900">
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                x-on:click="toggleSidebar()"
                                x-bind:aria-expanded="(window.innerWidth < 1024 ? mobileDrawerOpen : sidebarOpen).toString()"
                                aria-controls="erp-sidebar"
                                aria-label="Buka atau tutup menu sidebar"
                                class="btn-interactive inline-flex h-11 w-11 items-center justify-center rounded-md text-primary hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:hidden dark:text-sky-400 dark:hover:bg-slate-800"
                            >
                                <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>

                            <a href="{{ route('dashboard') }}" class="btn-interactive flex items-center rounded-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <span class="text-base font-medium text-primary lg:hidden dark:text-white">
                                    ERP MNCU
                                </span>
                                <span class="hidden text-[22px] font-medium text-primary lg:inline dark:text-white">
                                    ERP Internal MNC University
                                </span>
                            </a>
                        </div>

                        <div class="flex items-center gap-3 md:gap-4">
                            {{-- User dropdown di sebelah kiri tombol toggle tema --}}
                            <div class="relative" x-on:click.outside="userMenuOpen = false">
                                <button
                                    type="button"
                                    x-on:click="userMenuOpen = !userMenuOpen"
                                    aria-haspopup="menu"
                                    x-bind:aria-expanded="userMenuOpen.toString()"
                                    aria-label="Menu akun {{ Auth::user()->name }}"
                                    class="btn-interactive flex min-h-[44px] items-center gap-3 rounded-md px-2 py-1 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:hover:bg-slate-800"
                                >
                                    <div class="hidden text-right lg:block">
                                        <p class="text-base font-medium leading-tight text-primary dark:text-white">
                                            {{ Auth::user()->name }}
                                        </p>
                                        <p class="text-sm leading-tight text-ink-muted dark:text-slate-300">
                                            ID: {{ strtoupper(Auth::user()->username ?? 'USER') }}
                                        </p>
                                    </div>

                                    <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-slate-400 bg-primary-soft text-sm font-semibold text-primary lg:h-12 lg:w-12 dark:border-slate-500 dark:bg-slate-800 dark:text-sky-300">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                    </span>

                                    <svg
                                        aria-hidden="true"
                                        class="hidden h-4 w-4 text-ink-muted transition-transform duration-200 lg:block dark:text-slate-300"
                                        x-bind:class="{ 'rotate-180': userMenuOpen }"
                                        viewBox="0 0 20 20"
                                        fill="currentColor"
                                    >
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                    </svg>
                                </button>

                                <div
                                    x-show="userMenuOpen"
                                    x-cloak
                                    x-transition.opacity.duration.150ms
                                    role="menu"
                                    class="absolute right-0 mt-2 w-60 overflow-hidden rounded-md border border-line bg-white shadow-md dark:border-slate-700 dark:bg-slate-900"
                                >
                                    <div class="border-b border-line px-4 py-3 dark:border-slate-800">
                                        <p class="text-sm font-medium text-primary dark:text-white">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-ink-muted dark:text-slate-300">{{ Auth::user()->email }} · ID {{ strtoupper(Auth::user()->username ?? 'USER') }}</p>
                                    </div>

                                    <div class="py-1">
                                        <a
                                            href="{{ route('profile.show') }}"
                                            role="menuitem"
                                            class="btn-interactive flex h-11 items-center gap-3 px-4 text-sm {{ request()->routeIs('profile.show') ? 'bg-[#EEF2FF] font-semibold text-primary dark:bg-slate-800 dark:text-sky-300' : 'text-ink hover:bg-[#F3F4F6] dark:text-slate-100 dark:hover:bg-slate-800' }}"
                                        >
                                            <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-ink-secondary dark:text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <circle cx="12" cy="8" r="4" />
                                                <path stroke-linecap="round" d="M4 20c1.8-3.5 5-5 8-5s6.2 1.5 8 5" />
                                            </svg>
                                            <span>Detail Profil</span>
                                        </a>

                                        <a
                                            href="{{ route('profile.edit') }}"
                                            role="menuitem"
                                            class="btn-interactive flex h-11 items-center gap-3 px-4 text-sm {{ request()->routeIs('profile.edit') ? 'bg-[#EEF2FF] font-semibold text-primary dark:bg-slate-800 dark:text-sky-300' : 'text-ink hover:bg-[#F3F4F6] dark:text-slate-100 dark:hover:bg-slate-800' }}"
                                        >
                                            <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-ink-secondary dark:text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            <span>Edit Profil</span>
                                        </a>

                                        <a
                                            href="{{ route('profile.edit') }}#update-password"
                                            role="menuitem"
                                            class="btn-interactive flex h-11 items-center gap-3 px-4 text-sm text-ink hover:bg-[#F3F4F6] dark:text-slate-100 dark:hover:bg-slate-800"
                                        >
                                            <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-ink-secondary dark:text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <rect x="4" y="11" width="16" height="9" rx="2" />
                                                <path stroke-linecap="round" d="M8 11V7a4 4 0 1 1 8 0v4" />
                                            </svg>
                                            <span>Ubah Kata Sandi</span>
                                        </a>
                                    </div>

                                    <div class="border-t border-line py-1 dark:border-slate-800">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button
                                                type="submit"
                                                role="menuitem"
                                                class="btn-interactive flex h-11 w-full items-center gap-3 px-4 text-left text-sm font-medium text-rose-700 hover:bg-rose-50 dark:text-rose-300 dark:hover:bg-rose-950/50"
                                            >
                                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3-3l3-3m0 0l-3-3m3 3H9" />
                                                </svg>
                                                <span>Keluar</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- Tombol toggle Dark/Light Mode di posisi paling kanan navbar --}}
                            <x-theme-toggle />
                        </div>
                    </div>
                </header>

                @isset($header)
                    <div class="page-enter mx-auto w-full max-w-[1570px] px-4 pt-6 md:px-6 lg:px-[50px] lg:pt-8">
                        {{ $header }}
                    </div>
                @endisset

                <main class="page-enter mx-auto w-full max-w-[1570px] flex-1 px-3 py-6 md:px-6 lg:px-[50px] lg:py-8">
                    {{ $slot }}
                </main>

                <footer class="mt-8 border-t border-line bg-white py-5 text-center text-[13px] text-ink-muted md:text-sm lg:text-base dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
                    {{ date('Y') }} &copy; Hak Cipta MNC University.
                </footer>
                @endif
            </div>
        </div>
    </body>
</html>
