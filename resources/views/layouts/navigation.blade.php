@php
    $navUser = Auth::user();
    $badgeCounts = $sidebarBadges ?? ['approvals' => 0, 'notifications' => 0];
    $approvalBadgeCount = (int) ($badgeCounts['approvals'] ?? 0);
    $notificationBadgeCount = (int) ($badgeCounts['notifications'] ?? 0);
    $navItems = [];

    $navItems[] = [
        'label' => 'Dashboard',
        'route' => route('dashboard'),
        'active' => request()->routeIs('dashboard', 'dewan.dashboard'),
        'icon' => 'dashboard',
        'chip' => 'bg-indigo-50 text-mnc-navy dark:bg-[#1D4ED8]/20 dark:text-sky-300',
    ];

    if ($navUser?->isAdmin()) {
        $navItems = array_merge($navItems, [
            [
                'label' => 'Ticket Tracking',
                'route' => route('admin.tickets.tracking'),
                'active' => request()->routeIs('admin.tickets.tracking', 'admin.tickets.show'),
                'icon' => 'ticket',
                'chip' => 'bg-sky-50 text-sky-800 dark:bg-sky-500/15 dark:text-sky-300',
            ],
            [
                'label' => 'Activity Logs',
                'route' => route('admin.activity-logs.index'),
                'active' => request()->routeIs('admin.activity-logs.*'),
                'icon' => 'logs',
                'chip' => 'bg-purple-50 text-purple-800 dark:bg-purple-500/15 dark:text-purple-300',
            ],
            [
                'label' => 'History Ticket',
                'route' => route('admin.tickets.history'),
                'active' => request()->routeIs('admin.tickets.history*'),
                'icon' => 'history',
                'chip' => 'bg-teal-50 text-teal-800 dark:bg-teal-500/15 dark:text-teal-300',
            ],
            [
                'label' => 'Notifikasi',
                'route' => route('admin.notifications.index'),
                'active' => request()->routeIs('admin.notifications.*'),
                'icon' => 'notifications',
                'chip' => 'bg-orange-50 text-orange-800 dark:bg-orange-500/15 dark:text-orange-300',
                'badge' => $notificationBadgeCount,
                'badge_type' => 'notifications',
                'badge_label' => 'notifikasi belum dibaca',
            ],
            [
                'label' => 'Manajemen Pengguna',
                'route' => route('admin.users.index'),
                'active' => request()->routeIs('admin.users.*'),
                'icon' => 'users',
                'chip' => 'bg-emerald-50 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300',
            ],
            [
                'label' => 'Manajemen Aplikasi',
                'route' => route('applications.index'),
                'active' => request()->routeIs('applications.*'),
                'icon' => 'apps',
                'chip' => 'bg-indigo-50 text-mnc-navy dark:bg-[#1D4ED8]/20 dark:text-sky-300',
            ],
        ]);
    } elseif ($navUser?->isStaff()) {
        $navItems = array_merge($navItems, [
            [
                'label' => 'Membuat Ticket',
                'route' => route('staff.tickets.create'),
                'active' => request()->routeIs('staff.tickets.create', 'staff.tickets.show'),
                'icon' => 'create',
                'chip' => 'bg-sky-50 text-sky-800 dark:bg-sky-500/15 dark:text-sky-300',
            ],
            [
                'label' => 'History Ticket',
                'route' => route('staff.tickets.history'),
                'active' => request()->routeIs('staff.tickets.history*'),
                'icon' => 'history',
                'chip' => 'bg-teal-50 text-teal-800 dark:bg-teal-500/15 dark:text-teal-300',
            ],
            [
                'label' => 'Manajemen Notifikasi',
                'route' => route('staff.notifications.index'),
                'active' => request()->routeIs('staff.notifications.*'),
                'icon' => 'notifications',
                'chip' => 'bg-orange-50 text-orange-800 dark:bg-orange-500/15 dark:text-orange-300',
                'badge' => $notificationBadgeCount,
                'badge_type' => 'notifications',
                'badge_label' => 'notifikasi belum dibaca',
            ],
            [
                'label' => 'Pusat Bantuan',
                'route' => route('staff.help-center.index'),
                'active' => request()->routeIs('staff.help-center.*'),
                'icon' => 'help',
                'chip' => 'bg-blue-50 text-blue-800 dark:bg-blue-500/15 dark:text-blue-300',
            ],
            [
                'label' => 'Akun',
                'route' => route('staff.account.index'),
                'active' => request()->routeIs('staff.account.*'),
                'icon' => 'lock',
                'chip' => 'bg-emerald-50 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300',
            ],
        ]);
    } elseif ($navUser?->isHeadOfIt()) {
        $navItems = array_merge($navItems, [
            [
                'label' => 'Manajemen Ticket',
                'route' => route('it-head.tickets.index'),
                'active' => request()->routeIs('it-head.tickets.index', 'it-head.tickets.rejected'),
                'icon' => 'check-circle',
                'chip' => 'bg-sky-50 text-sky-800 dark:bg-sky-500/15 dark:text-sky-300',
            ],
            [
                'label' => 'Monitoring Ticket',
                'route' => route('it-head.monitoring.index'),
                'active' => request()->routeIs('it-head.monitoring.*'),
                'icon' => 'monitor',
                'chip' => 'bg-purple-50 text-purple-800 dark:bg-purple-500/15 dark:text-purple-300',
            ],
            [
                'label' => 'Persetujuan Permintaan',
                'route' => route('it-head.approvals.index'),
                'active' => request()->routeIs('it-head.approvals.*'),
                'icon' => 'approval',
                'chip' => 'bg-emerald-50 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300',
                'badge' => $approvalBadgeCount,
                'badge_type' => 'approvals',
                'badge_label' => 'permintaan menunggu persetujuan',
            ],
            [
                'label' => 'Pembuatan Ticket',
                'route' => route('it-head.tickets.create'),
                'active' => request()->routeIs('it-head.tickets.create'),
                'icon' => 'create',
                'chip' => 'bg-teal-50 text-teal-800 dark:bg-teal-500/15 dark:text-teal-300',
            ],
            [
                'label' => 'Manajemen Notifikasi',
                'route' => route('it-head.notifications.index'),
                'active' => request()->routeIs('it-head.notifications.*'),
                'icon' => 'notifications',
                'chip' => 'bg-orange-50 text-orange-800 dark:bg-orange-500/15 dark:text-orange-300',
                'badge' => $notificationBadgeCount,
                'badge_type' => 'notifications',
                'badge_label' => 'notifikasi belum dibaca',
            ],
            [
                'label' => 'Manajemen Aplikasi',
                'route' => route('applications.index'),
                'active' => request()->routeIs('applications.*'),
                'icon' => 'apps',
                'chip' => 'bg-indigo-50 text-mnc-navy dark:bg-[#1D4ED8]/20 dark:text-sky-300',
            ],
        ]);
    } elseif ($navUser?->isDewan()) {
        $navItems = array_merge($navItems, [
            [
                'label' => 'Manajemen Ticket',
                'route' => route('dewan.tickets.index'),
                'active' => request()->routeIs('dewan.tickets.*'),
                'icon' => 'ticket',
                'chip' => 'bg-sky-50 text-sky-800 dark:bg-sky-500/15 dark:text-sky-300',
            ],
            [
                'label' => 'Persetujuan Permintaan',
                'route' => route('dewan.approvals.index'),
                'active' => request()->routeIs('dewan.approvals.*'),
                'icon' => 'approval',
                'chip' => 'bg-emerald-50 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300',
                'badge' => $approvalBadgeCount,
                'badge_type' => 'approvals',
                'badge_label' => 'permintaan menunggu persetujuan',
            ],
            [
                'label' => 'History Ticket',
                'route' => route('dewan.history.index'),
                'active' => request()->routeIs('dewan.history.*'),
                'icon' => 'history',
                'chip' => 'bg-teal-50 text-teal-800 dark:bg-teal-500/15 dark:text-teal-300',
            ],
            [
                'label' => 'Manajemen Notifikasi',
                'route' => route('dewan.notifications.index'),
                'active' => request()->routeIs('dewan.notifications.*'),
                'icon' => 'notifications',
                'chip' => 'bg-orange-50 text-orange-800 dark:bg-orange-500/15 dark:text-orange-300',
                'badge' => $notificationBadgeCount,
                'badge_type' => 'notifications',
                'badge_label' => 'notifikasi belum dibaca',
            ],
        ]);
    }
@endphp

{{-- Mobile drawer backdrop --}}
<div
    x-show="mobileDrawerOpen"
    x-cloak
    x-on:click="mobileDrawerOpen = false"
    aria-hidden="true"
    class="fixed inset-0 z-40 bg-ws-canvas/70 lg:hidden"
></div>

<aside
    id="erp-sidebar"
    aria-label="Navigasi Portal ERP"
    x-bind:class="{
        'translate-x-0': mobileDrawerOpen,
        '-translate-x-full lg:translate-x-0': !mobileDrawerOpen,
        'lg:w-64': sidebarOpen,
        'lg:w-[76px]': !sidebarOpen
    }"
    class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col border-r border-ws-light-border bg-white transition-[width,transform] duration-150 ease-out motion-reduce:transition-none lg:sticky lg:top-0 lg:z-30 lg:h-dvh dark:border-ws-border dark:bg-ws-surface"
>
    {{-- Top Brand Section + Compact Collapse Rail Toggle --}}
    <div
        class="flex h-16 shrink-0 items-center border-b border-ws-light-border px-3 dark:border-ws-border"
        x-bind:class="sidebarOpen ? 'justify-between gap-2' : 'justify-center'"
    >
        <a
            href="{{ route('dashboard') }}"
            aria-label="Beranda Portal ERP MNC University"
            class="inline-flex min-w-0 items-center gap-2.5 rounded-xl p-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
            x-show="sidebarOpen"
        >
            <img
                src="{{ asset('images/mnc-logo.png') }}"
                alt="MNC University"
                width="557"
                height="448"
                class="h-8 w-auto shrink-0 dark:brightness-0 dark:invert"
            >
            <span class="min-w-0 leading-tight">
                <span class="block truncate text-sm font-semibold tracking-tight text-mnc-navy dark:text-slate-100">
                    MNC University
                </span>
                <span class="block truncate text-[11px] font-medium text-slate-500 dark:text-slate-400">
                    ERP Ticketing
                </span>
            </span>
        </a>

        <button
            id="sidebar-burger-btn"
            type="button"
            x-on:click="toggleSidebar()"
            x-bind:aria-expanded="sidebarOpen.toString()"
            aria-controls="erp-sidebar"
            x-bind:aria-label="sidebarOpen ? 'Ciutkan sidebar' : 'Bentangkan sidebar'"
            x-bind:title="sidebarOpen ? 'Ciutkan sidebar' : 'Bentangkan sidebar'"
            class="btn-interactive hidden h-9 w-9 shrink-0 items-center justify-center rounded-xl text-slate-500 hover:bg-ws-light-hover hover:text-mnc-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue lg:inline-flex dark:text-slate-400 dark:hover:bg-ws-hover dark:hover:text-sky-300 dark:focus-visible:ring-sky-400"
        >
            <svg
                aria-hidden="true"
                class="h-4 w-4"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
            >
                <rect x="3" y="4" width="18" height="16" rx="2" />
                <path stroke-linecap="round" d="M9 4v16" />
                <path x-show="sidebarOpen" stroke-linecap="round" stroke-linejoin="round" d="m15 10-2 2 2 2" />
                <path x-show="!sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" d="m13 10 2 2-2 2" />
            </svg>
        </button>

        <button
            type="button"
            x-on:click="mobileDrawerOpen = false"
            aria-label="Tutup menu"
            class="btn-interactive inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-slate-500 hover:bg-ws-light-hover hover:text-mnc-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue lg:hidden dark:text-slate-400 dark:hover:bg-ws-hover dark:hover:text-sky-300 dark:focus-visible:ring-sky-400"
        >
            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Middle Navigation Links --}}
    <nav aria-label="Daftar fitur ERP" class="scrollbar-none flex-1 overflow-y-auto px-3 py-4">
        <ul class="space-y-1.5">
            @foreach ($navItems as $item)
                @php
                    $badgeCount = (int) ($item['badge'] ?? 0);
                    $badgeDisplay = $badgeCount > 99 ? '99+' : (string) $badgeCount;
                    $badgeType = $item['badge_type'] ?? null;
                    $badgeLabel = $item['badge_label'] ?? null;
                    $accessibleLabel = $badgeCount > 0 && $badgeLabel
                        ? $item['label'].' ('.$badgeCount.' '.$badgeLabel.')'
                        : $item['label'];
                    $badgeColorClasses = $item['active']
                        ? 'bg-amber-400 text-slate-950'
                        : 'bg-rose-700 text-white dark:bg-rose-500 dark:text-slate-950';
                    $cornerRingClasses = $item['active']
                        ? 'ring-2 ring-mnc-navy dark:ring-mnc-blue'
                        : 'ring-2 ring-white dark:ring-ws-surface';
                @endphp
                <li>
                    <a
                        href="{{ $item['route'] }}"
                        aria-label="{{ $accessibleLabel }}"
                        title="{{ $accessibleLabel }}"
                        @if ($item['active']) aria-current="page" @endif
                        x-bind:class="sidebarOpen ? 'px-2.5 justify-start' : 'px-0 justify-center'"
                        class="btn-interactive flex min-h-[44px] items-center gap-3 rounded-xl py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400 {{ $item['active'] ? 'bg-mnc-navy font-semibold text-white dark:bg-mnc-blue dark:text-white' : 'text-slate-700 hover:bg-ws-light-hover hover:text-mnc-navy dark:text-slate-300 dark:hover:bg-ws-hover dark:hover:text-slate-100' }}"
                    >
                        <span
                            class="relative flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $item['active'] ? 'bg-white/15 text-white' : $item['chip'] }}"
                        >
                            @if ($item['icon'] === 'dashboard')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <rect x="3" y="3" width="7" height="9" rx="1.5" />
                                    <rect x="14" y="3" width="7" height="5" rx="1.5" />
                                    <rect x="14" y="12" width="7" height="9" rx="1.5" />
                                    <rect x="3" y="16" width="7" height="5" rx="1.5" />
                                </svg>
                            @elseif ($item['icon'] === 'ticket')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v3a2 2 0 1 0 0 4v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3a2 2 0 1 0 0-4V7z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8" />
                                </svg>
                            @elseif ($item['icon'] === 'logs')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                                    <rect x="9" y="3" width="6" height="4" rx="1" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6M9 16h4" />
                                </svg>
                            @elseif ($item['icon'] === 'history')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.05 11a9 9 0 1 1 1.45 5.45M3 16v-5h5" />
                                </svg>
                            @elseif ($item['icon'] === 'notifications')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9" />
                                </svg>
                            @elseif ($item['icon'] === 'users')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                </svg>
                            @elseif ($item['icon'] === 'apps')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <rect x="3" y="4" width="8" height="7" rx="1.5" />
                                    <rect x="13" y="4" width="8" height="7" rx="1.5" />
                                    <rect x="3" y="13" width="8" height="7" rx="1.5" />
                                    <rect x="13" y="13" width="8" height="7" rx="1.5" />
                                </svg>
                            @elseif ($item['icon'] === 'create')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                                </svg>
                            @elseif ($item['icon'] === 'help')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <circle cx="12" cy="12" r="9" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9a2.5 2.5 0 0 1 4.9.8c0 1.6-2.4 2-2.4 3.4M12 17h.01" />
                                </svg>
                            @elseif ($item['icon'] === 'lock')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <rect x="4" y="11" width="16" height="9" rx="2" />
                                    <path stroke-linecap="round" d="M8 11V7a4 4 0 1 1 8 0v4" />
                                </svg>
                            @elseif ($item['icon'] === 'check-circle')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                                </svg>
                            @elseif ($item['icon'] === 'monitor')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <rect x="2" y="3" width="20" height="14" rx="2" />
                                    <path stroke-linecap="round" d="M8 21h8M12 17v4" />
                                </svg>
                            @elseif ($item['icon'] === 'approval')
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9 2 2 4-4" />
                                </svg>
                            @endif

                            @if ($badgeCount > 0)
                                <span
                                    x-show="!sidebarOpen"
                                    x-cloak
                                    aria-hidden="true"
                                    class="pointer-events-none absolute -right-1.5 -top-1.5 inline-flex h-[18px] min-w-[18px] items-center justify-center rounded-full px-1 font-mono text-[10px] font-bold leading-none tabular-nums {{ $badgeColorClasses }} {{ $cornerRingClasses }}"
                                >
                                    {{ $badgeDisplay }}
                                </span>
                            @endif
                        </span>

                        <span x-show="sidebarOpen" class="flex-1 truncate">{{ $item['label'] }}</span>

                        @if ($badgeCount > 0)
                            <span
                                x-show="sidebarOpen"
                                data-nav-badge="{{ $badgeType }}"
                                aria-hidden="true"
                                class="ml-auto inline-flex h-5 min-w-[22px] shrink-0 items-center justify-center rounded-full px-1.5 font-mono text-[11px] font-semibold leading-none tabular-nums {{ $badgeColorClasses }}"
                            >
                                {{ $badgeDisplay }}
                            </span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- Bottom Section: Account Profile + Log Out pinned at the bottom of sidebar --}}
    <div class="mt-auto shrink-0 border-t border-ws-light-border p-3 dark:border-ws-border">
        {{-- Account / Profile Popover Trigger --}}
        <div class="relative" x-on:click.outside="userMenuOpen = false">
            <button
                type="button"
                x-on:click="userMenuOpen = !userMenuOpen"
                aria-haspopup="menu"
                x-bind:aria-expanded="userMenuOpen.toString()"
                aria-label="Profil akun {{ $navUser?->name }}"
                title="{{ $navUser?->name }} (ID: {{ strtoupper($navUser?->username ?? 'USER') }})"
                x-bind:class="sidebarOpen ? 'px-2.5 justify-between' : 'px-0 justify-center'"
                class="btn-interactive flex min-h-[44px] w-full items-center gap-2.5 rounded-xl py-2 text-left hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
            >
                <span class="flex min-w-0 items-center gap-2.5">
                    <span
                        aria-hidden="true"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-mnc-navy/25 bg-mnc-navy text-xs font-semibold text-white dark:border-sky-400/40 dark:bg-[#1D4ED8]/35 dark:text-sky-200"
                    >
                        {{ strtoupper(substr($navUser?->name ?? 'US', 0, 2)) }}
                    </span>

                    <span x-show="sidebarOpen" class="min-w-0 leading-tight">
                        <span class="block truncate text-sm font-semibold text-slate-900 dark:text-slate-100">
                            {{ $navUser?->name }}
                        </span>
                        <span class="block truncate font-mono text-[11px] text-slate-500 dark:text-slate-400">
                            ID: {{ strtoupper($navUser?->username ?? 'USER') }}
                        </span>
                    </span>
                </span>

                <svg
                    x-show="sidebarOpen"
                    aria-hidden="true"
                    class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-150"
                    x-bind:class="{ 'rotate-180': userMenuOpen }"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                >
                    <path fill-rule="evenodd" d="M14.77 12.79a.75.75 0 0 1-1.06-.02L10 8.832 6.29 12.77a.75.75 0 1 1-1.08-1.04l4.25-4.5a.75.75 0 0 1 1.08 0l4.25 4.5a.75.75 0 0 1-.02 1.06Z" clip-rule="evenodd" />
                </svg>
            </button>

            {{-- Upward Profile Menu --}}
            <div
                x-show="userMenuOpen"
                x-cloak
                role="menu"
                x-bind:class="sidebarOpen ? 'bottom-full left-0 mb-2 w-full' : 'bottom-0 left-full ml-2 w-56'"
                class="absolute z-50 overflow-hidden rounded-xl border border-ws-light-border bg-white shadow-md dark:border-ws-border dark:bg-ws-surface"
            >
                <div class="border-b border-ws-light-border px-3.5 py-2.5 dark:border-ws-border">
                    <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $navUser?->name }}</p>
                    <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $navUser?->roleLabel() }}</p>
                </div>

                <div class="p-1.5">
                    <a
                        href="{{ route('profile.show') }}"
                        role="menuitem"
                        class="btn-interactive flex min-h-[38px] items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-sm text-slate-700 hover:bg-ws-light-hover hover:text-mnc-navy dark:text-slate-200 dark:hover:bg-ws-hover dark:hover:text-sky-200"
                    >
                        <span>Detail Profil</span>
                    </a>
                    <a
                        href="{{ route('profile.edit') }}"
                        role="menuitem"
                        class="btn-interactive flex min-h-[38px] items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-sm text-slate-700 hover:bg-ws-light-hover hover:text-mnc-navy dark:text-slate-200 dark:hover:bg-ws-hover dark:hover:text-sky-200"
                    >
                        <span>Edit Profil</span>
                    </a>
                    <a
                        href="{{ route('profile.edit') }}#update-password"
                        role="menuitem"
                        class="btn-interactive flex min-h-[38px] items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-sm text-slate-700 hover:bg-ws-light-hover hover:text-mnc-navy dark:text-slate-200 dark:hover:bg-ws-hover dark:hover:text-sky-200"
                    >
                        <span>Ubah Kata Sandi</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Log Out Button right beneath Account --}}
        <form method="POST" action="{{ route('logout') }}" class="mt-1.5">
            @csrf
            <button
                type="submit"
                aria-label="Keluar"
                title="Keluar"
                x-bind:class="sidebarOpen ? 'px-2.5 justify-start' : 'px-0 justify-center'"
                class="btn-interactive flex min-h-[44px] w-full items-center gap-3 rounded-xl py-2 text-sm font-medium text-rose-700 hover:bg-rose-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 dark:text-rose-300 dark:hover:bg-rose-950/50 dark:focus-visible:ring-rose-400"
            >
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300">
                    <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3-3 3-3m0 0-3-3m3 3H9" />
                    </svg>
                </span>
                <span x-show="sidebarOpen" class="truncate">Keluar</span>
            </button>
        </form>
    </div>
</aside>
