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
        $navUser = Auth::user();
        $badgeCounts = $sidebarBadges ?? ['approvals' => 0, 'notifications' => 0];
        $approvalBadgeCount = (int) ($badgeCounts['approvals'] ?? 0);
        $notificationBadgeCount = (int) ($badgeCounts['notifications'] ?? 0);
        $drawerBadgeTotal = $approvalBadgeCount + $notificationBadgeCount;
        $drawerBadgeDisplay = $drawerBadgeTotal > 99 ? '99+' : (string) $drawerBadgeTotal;
        $notificationBellDisplay = $notificationBadgeCount > 99 ? '99+' : (string) $notificationBadgeCount;

        $notificationRoute = match (true) {
            (bool) $navUser?->isAdmin() => route('admin.notifications.index'),
            (bool) $navUser?->isHeadOfIt() => route('it-head.notifications.index'),
            (bool) $navUser?->isDewan() => route('dewan.notifications.index'),
            default => route('staff.notifications.index'),
        };
    @endphp
    <body
        class="font-sans text-slate-900 antialiased bg-ws-light-canvas dark:bg-ws-canvas dark:text-slate-100"
        x-data="{
            drawerOpen: false,
            userMenuOpen: false,
            accountGroupOpen: @js(request()->routeIs('profile.*')),
            dark: document.documentElement.classList.contains('dark'),
            flying: false,
            toggleTheme() {
                this.flying = true;
                this.dark = !this.dark;
                document.documentElement.classList.toggle('dark', this.dark);
                try { localStorage.setItem('erp_theme', this.dark ? 'dark' : 'light'); } catch (e) {}
                setTimeout(() => { this.flying = false; }, 560);
            },
            openDrawer() {
                this.drawerOpen = true;
                this.userMenuOpen = false;
                this.$nextTick(() => {
                    this.$refs.drawerCloseBtn?.focus();
                });
            },
            closeDrawer(restoreFocus = false) {
                this.drawerOpen = false;
                if (restoreFocus) {
                    this.$nextTick(() => {
                        this.$refs.burgerBtn?.focus();
                    });
                }
            },
            toggleDrawer() {
                if (this.drawerOpen) {
                    this.closeDrawer(true);
                } else {
                    this.openDrawer();
                }
            }
        }"
        x-on:keydown.escape.window="if (drawerOpen) { closeDrawer(true); } userMenuOpen = false;"
        x-bind:class="{ 'overflow-hidden': drawerOpen }"
    >
        <div class="flex min-h-dvh flex-col">
            {{-- Off-canvas Sidebar Drawer --}}
            @include('layouts.navigation')

            {{-- Floating Card Navbar (spesifikasi-desain-ui.md section 4) --}}
            <div class="sticky top-3 z-40 mx-auto w-full max-w-[1488px] px-3 sm:top-4 sm:px-6">
                <header
                    class="flex h-14 items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white/95 px-3 shadow-md backdrop-blur sm:h-[70px] sm:px-6 dark:border-ws-border dark:bg-ws-surface/95"
                >
                    {{-- Left: Hamburger + Logo + App Title --}}
                    <div class="flex min-w-0 items-center gap-2 sm:gap-3.5">
                        <button
                            id="sidebar-burger-btn"
                            x-ref="burgerBtn"
                            type="button"
                            x-on:click="toggleDrawer()"
                            x-bind:aria-expanded="drawerOpen.toString()"
                            aria-controls="erp-sidebar"
                            aria-label="{{ $drawerBadgeTotal > 0 ? 'Buka menu navigasi ('.$drawerBadgeTotal.' pemberitahuan menunggu)' : 'Buka menu navigasi' }}"
                            class="btn-interactive relative inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-mnc-navy hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.5h16M4 12h16M4 17.5h16" />
                            </svg>
                            @if ($drawerBadgeTotal > 0)
                                <span
                                    aria-hidden="true"
                                    class="pointer-events-none absolute right-0.5 top-0.5 inline-flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-rose-700 px-1 font-mono text-[10px] font-bold leading-none tabular-nums text-white ring-2 ring-white dark:bg-rose-500 dark:text-slate-950 dark:ring-ws-surface"
                                >
                                    {{ $drawerBadgeDisplay }}
                                </span>
                            @endif
                        </button>

                        <a
                            href="{{ route('dashboard') }}"
                            class="btn-interactive flex min-w-0 items-center gap-2.5 rounded-xl py-1 pr-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                        >
                            <img
                                src="{{ asset('images/mnc-logo.png') }}"
                                alt="MNC University"
                                width="557"
                                height="448"
                                class="h-7 w-auto shrink-0 sm:h-8 dark:brightness-0 dark:invert"
                            >
                            <span class="truncate text-[15px] font-medium tracking-tight text-mnc-navy sm:hidden dark:text-slate-100">
                                Portal ERP MNCU
                            </span>
                            <span class="hidden truncate text-lg font-medium tracking-tight text-mnc-navy sm:inline lg:text-[21px] dark:text-slate-100">
                                Portal ERP Internal MNC University
                            </span>
                        </a>
                    </div>

                    {{-- Right: Theme Toggle + Notification Bell + User Pill Dropdown --}}
                    <div class="flex shrink-0 items-center gap-1.5 sm:gap-3">
                        <div class="hidden sm:block">
                            <x-theme-toggle />
                        </div>

                        <a
                            href="{{ $notificationRoute }}"
                            aria-label="{{ $notificationBadgeCount > 0 ? 'Buka notifikasi ('.$notificationBadgeCount.' belum dibaca)' : 'Buka notifikasi' }}"
                            title="Notifikasi"
                            class="btn-interactive inline-flex h-11 items-center justify-center gap-1.5 rounded-xl px-2.5 text-mnc-navy hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <svg aria-hidden="true" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0 1 18 14.158V11a6 6 0 1 0-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 1 1-6 0" />
                            </svg>
                            <span class="font-mono text-sm font-semibold tabular-nums text-mnc-navy dark:text-slate-100">
                                {{ $notificationBellDisplay }}
                            </span>
                        </a>

                        {{-- User Profile Pill Dropdown --}}
                        <div class="relative" x-on:click.outside="userMenuOpen = false">
                            <button
                                type="button"
                                x-on:click="userMenuOpen = !userMenuOpen"
                                aria-haspopup="menu"
                                x-bind:aria-expanded="userMenuOpen.toString()"
                                aria-label="Menu akun {{ $navUser?->name }}"
                                class="btn-interactive inline-flex min-h-[44px] items-center gap-2.5 rounded-full border border-slate-200/90 bg-white py-1 pl-1 pr-1 hover:border-mnc-navy/35 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue sm:pl-4 sm:pr-2.5 dark:border-ws-border dark:bg-ws-canvas dark:hover:border-sky-400/50 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                            >
                                <span class="hidden min-w-0 text-right leading-tight sm:block">
                                    <span class="block max-w-[160px] truncate text-xs font-semibold uppercase tracking-wide text-mnc-navy lg:max-w-[200px] lg:text-[13px] dark:text-slate-100">
                                        {{ $navUser?->name }}
                                    </span>
                                    <span class="block max-w-[160px] truncate font-mono text-[11px] text-slate-600 lg:max-w-[200px] dark:text-slate-400">
                                        {{ strtoupper($navUser?->username ?? 'USER') }}
                                    </span>
                                </span>

                                <span
                                    aria-hidden="true"
                                    class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full border border-slate-300 bg-slate-100 text-slate-600 sm:h-10 sm:w-10 dark:border-ws-border dark:bg-ws-surface dark:text-sky-300"
                                >
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                                        <path fill-rule="evenodd" d="M12 3.75a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9Zm-7.5 16.5a7.5 7.5 0 0 1 15 0 .75.75 0 0 1-.75.75h-13.5a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                    </svg>
                                </span>

                                <svg
                                    aria-hidden="true"
                                    class="hidden h-4 w-4 shrink-0 text-slate-500 transition-transform duration-150 sm:block dark:text-slate-400"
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
                                class="absolute right-0 mt-2 w-60 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-md dark:border-ws-border dark:bg-ws-surface"
                            >
                                <div class="border-b border-slate-100 px-4 py-3 dark:border-ws-border">
                                    <p class="truncate text-sm font-semibold text-mnc-navy dark:text-slate-100">{{ $navUser?->name }}</p>
                                    <p class="mt-0.5 truncate text-xs text-slate-600 dark:text-slate-400">{{ $navUser?->roleLabel() }}</p>
                                    <p class="mt-0.5 truncate font-mono text-[11px] text-slate-500 dark:text-slate-400">ID: {{ strtoupper($navUser?->username ?? 'USER') }}</p>
                                </div>

                                <div class="p-1.5">
                                    <a
                                        href="{{ route('profile.show') }}"
                                        role="menuitem"
                                        class="btn-interactive flex min-h-[44px] items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-100 hover:text-mnc-navy dark:text-slate-200 dark:hover:bg-ws-hover dark:hover:text-sky-200"
                                    >
                                        <svg aria-hidden="true" class="h-4 w-4 text-slate-500 dark:text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="12" cy="8" r="4" />
                                            <path stroke-linecap="round" d="M5 20a7 7 0 0 1 14 0" />
                                        </svg>
                                        <span>Detail Profil</span>
                                    </a>
                                    <a
                                        href="{{ route('profile.edit') }}"
                                        role="menuitem"
                                        class="btn-interactive flex min-h-[44px] items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-100 hover:text-mnc-navy dark:text-slate-200 dark:hover:bg-ws-hover dark:hover:text-sky-200"
                                    >
                                        <svg aria-hidden="true" class="h-4 w-4 text-slate-500 dark:text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.25 2.25 0 1 1 3.182 3.182L7.5 20.213 3 21l.787-4.5L16.862 4.487Z" />
                                        </svg>
                                        <span>Edit Profil</span>
                                    </a>
                                    <a
                                        href="{{ route('profile.edit') }}#update-password"
                                        role="menuitem"
                                        class="btn-interactive flex min-h-[44px] items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-100 hover:text-mnc-navy dark:text-slate-200 dark:hover:bg-ws-hover dark:hover:text-sky-200"
                                    >
                                        <svg aria-hidden="true" class="h-4 w-4 text-slate-500 dark:text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <rect x="4" y="11" width="16" height="9" rx="2" />
                                            <path stroke-linecap="round" d="M8 11V7a4 4 0 1 1 8 0v4" />
                                        </svg>
                                        <span>Ubah Kata Sandi</span>
                                    </a>
                                </div>

                                <div class="border-t border-slate-100 p-1.5 sm:hidden dark:border-ws-border">
                                    <div class="flex items-center justify-between px-3 py-2">
                                        <span class="text-xs font-medium text-slate-600 dark:text-slate-300">Tema Tampilan</span>
                                        <x-theme-toggle />
                                    </div>
                                </div>

                                <div class="border-t border-slate-100 p-1.5 dark:border-ws-border">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            role="menuitem"
                                            class="btn-interactive flex min-h-[44px] w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-sm font-semibold text-rose-700 hover:bg-rose-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 dark:text-rose-300 dark:hover:bg-rose-950/50"
                                        >
                                            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3-3 3-3m0 0-3-3m3 3H9" />
                                            </svg>
                                            <span>Keluar</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>
            </div>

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

            <footer class="mt-auto border-t border-slate-200/80 bg-white px-6 py-5 text-center text-xs text-slate-600 sm:text-sm dark:border-ws-border dark:bg-ws-canvas dark:text-slate-400">
                {{ date('Y') }} &copy; Hak Cipta Universitas Media Nusantara Citra.
            </footer>
        </div>
    </body>
</html>
