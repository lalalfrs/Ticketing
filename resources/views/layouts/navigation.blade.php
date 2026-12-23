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
        'chip' => 'bg-indigo-100/80 text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300',
    ];

    if ($navUser?->isAdmin()) {
        $navItems = array_merge($navItems, [
            [
                'label' => 'Ticket Tracking',
                'route' => route('admin.tickets.tracking'),
                'active' => request()->routeIs('admin.tickets.tracking', 'admin.tickets.show'),
                'icon' => 'ticket',
                'chip' => 'bg-sky-100/80 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300',
            ],
            [
                'label' => 'Activity Logs',
                'route' => route('admin.activity-logs.index'),
                'active' => request()->routeIs('admin.activity-logs.*'),
                'icon' => 'logs',
                'chip' => 'bg-violet-100/80 text-violet-700 dark:bg-violet-950/70 dark:text-violet-300',
            ],
            [
                'label' => 'History Ticket',
                'route' => route('admin.tickets.history'),
                'active' => request()->routeIs('admin.tickets.history*'),
                'icon' => 'history',
                'chip' => 'bg-teal-100/80 text-teal-700 dark:bg-teal-950/70 dark:text-teal-300',
            ],
            [
                'label' => 'Notifikasi',
                'route' => route('admin.notifications.index'),
                'active' => request()->routeIs('admin.notifications.*'),
                'icon' => 'notifications',
                'chip' => 'bg-orange-100/80 text-orange-700 dark:bg-orange-950/70 dark:text-orange-300',
                'badge' => $notificationBadgeCount,
                'badge_type' => 'notifications',
                'badge_label' => 'notifikasi belum dibaca',
            ],
            [
                'label' => 'Manajemen Pengguna',
                'route' => route('admin.users.index'),
                'active' => request()->routeIs('admin.users.*'),
                'icon' => 'users',
                'chip' => 'bg-emerald-100/80 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300',
            ],
            [
                'label' => 'Manajemen Aplikasi',
                'route' => route('applications.index'),
                'active' => request()->routeIs('applications.*'),
                'icon' => 'apps',
                'chip' => 'bg-blue-100/80 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300',
            ],
        ]);
    } elseif ($navUser?->isStaff()) {
        $navItems = array_merge($navItems, [
            [
                'label' => 'Membuat Ticket',
                'route' => route('staff.tickets.create'),
                'active' => request()->routeIs('staff.tickets.create', 'staff.tickets.show'),
                'icon' => 'create',
                'chip' => 'bg-sky-100/80 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300',
            ],
            [
                'label' => 'History Ticket',
                'route' => route('staff.tickets.history'),
                'active' => request()->routeIs('staff.tickets.history*'),
                'icon' => 'history',
                'chip' => 'bg-teal-100/80 text-teal-700 dark:bg-teal-950/70 dark:text-teal-300',
            ],
            [
                'label' => 'Manajemen Notifikasi',
                'route' => route('staff.notifications.index'),
                'active' => request()->routeIs('staff.notifications.*'),
                'icon' => 'notifications',
                'chip' => 'bg-orange-100/80 text-orange-700 dark:bg-orange-950/70 dark:text-orange-300',
                'badge' => $notificationBadgeCount,
                'badge_type' => 'notifications',
                'badge_label' => 'notifikasi belum dibaca',
            ],
            [
                'label' => 'Pusat Bantuan',
                'route' => route('staff.help-center.index'),
                'active' => request()->routeIs('staff.help-center.*'),
                'icon' => 'help',
                'chip' => 'bg-violet-100/80 text-violet-700 dark:bg-violet-950/70 dark:text-violet-300',
            ],
            [
                'label' => 'Akun',
                'route' => route('staff.account.index'),
                'active' => request()->routeIs('staff.account.*'),
                'icon' => 'lock',
                'chip' => 'bg-emerald-100/80 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300',
            ],
        ]);
    } elseif ($navUser?->isHeadOfIt()) {
        $navItems = array_merge($navItems, [
            [
                'label' => 'Manajemen Ticket',
                'route' => route('it-head.tickets.index'),
                'active' => request()->routeIs('it-head.tickets.index', 'it-head.tickets.rejected'),
                'icon' => 'check-circle',
                'chip' => 'bg-sky-100/80 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300',
            ],
            [
                'label' => 'Monitoring Ticket',
                'route' => route('it-head.monitoring.index'),
                'active' => request()->routeIs('it-head.monitoring.*'),
                'icon' => 'monitor',
                'chip' => 'bg-violet-100/80 text-violet-700 dark:bg-violet-950/70 dark:text-violet-300',
            ],
            [
                'label' => 'Persetujuan Permintaan',
                'route' => route('it-head.approvals.index'),
                'active' => request()->routeIs('it-head.approvals.*'),
                'icon' => 'approval',
                'chip' => 'bg-emerald-100/80 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300',
                'badge' => $approvalBadgeCount,
                'badge_type' => 'approvals',
                'badge_label' => 'permintaan menunggu persetujuan',
            ],
            [
                'label' => 'Pembuatan Ticket',
                'route' => route('it-head.tickets.create'),
                'active' => request()->routeIs('it-head.tickets.create'),
                'icon' => 'create',
                'chip' => 'bg-teal-100/80 text-teal-700 dark:bg-teal-950/70 dark:text-teal-300',
            ],
            [
                'label' => 'Manajemen Notifikasi',
                'route' => route('it-head.notifications.index'),
                'active' => request()->routeIs('it-head.notifications.*'),
                'icon' => 'notifications',
                'chip' => 'bg-orange-100/80 text-orange-700 dark:bg-orange-950/70 dark:text-orange-300',
                'badge' => $notificationBadgeCount,
                'badge_type' => 'notifications',
                'badge_label' => 'notifikasi belum dibaca',
            ],
            [
                'label' => 'Manajemen Aplikasi',
                'route' => route('applications.index'),
                'active' => request()->routeIs('applications.*'),
                'icon' => 'apps',
                'chip' => 'bg-blue-100/80 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300',
            ],
        ]);
    } elseif ($navUser?->isDewan()) {
        $navItems = array_merge($navItems, [
            [
                'label' => 'Manajemen Ticket',
                'route' => route('dewan.tickets.index'),
                'active' => request()->routeIs('dewan.tickets.*'),
                'icon' => 'ticket',
                'chip' => 'bg-sky-100/80 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300',
            ],
            [
                'label' => 'Persetujuan Permintaan',
                'route' => route('dewan.approvals.index'),
                'active' => request()->routeIs('dewan.approvals.*'),
                'icon' => 'approval',
                'chip' => 'bg-emerald-100/80 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300',
                'badge' => $approvalBadgeCount,
                'badge_type' => 'approvals',
                'badge_label' => 'permintaan menunggu persetujuan',
            ],
            [
                'label' => 'History Ticket',
                'route' => route('dewan.history.index'),
                'active' => request()->routeIs('dewan.history.*'),
                'icon' => 'history',
                'chip' => 'bg-teal-100/80 text-teal-700 dark:bg-teal-950/70 dark:text-teal-300',
            ],
            [
                'label' => 'Manajemen Notifikasi',
                'route' => route('dewan.notifications.index'),
                'active' => request()->routeIs('dewan.notifications.*'),
                'icon' => 'notifications',
                'chip' => 'bg-orange-100/80 text-orange-700 dark:bg-orange-950/70 dark:text-orange-300',
                'badge' => $notificationBadgeCount,
                'badge_type' => 'notifications',
                'badge_label' => 'notifikasi belum dibaca',
            ],
        ]);
    }
@endphp

{{-- Off-canvas Backdrop --}}
<div
    x-show="drawerOpen"
    x-cloak
    x-transition:enter="transition-opacity duration-200 ease-out"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity duration-150 ease-in"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    x-on:click="closeDrawer(true)"
    aria-hidden="true"
    class="fixed inset-0 z-50 bg-slate-900/45 motion-reduce:transition-none"
></div>

{{-- Off-canvas Drawer Sidebar (spesifikasi-desain-ui.md section 5) --}}
<aside
    id="erp-sidebar"
    role="dialog"
    aria-modal="true"
    aria-label="Navigasi Portal ERP"
    x-bind:aria-hidden="(!drawerOpen).toString()"
    x-bind:class="drawerOpen ? 'translate-x-0' : '-translate-x-full pointer-events-none'"
    class="fixed inset-y-0 left-0 z-50 flex h-dvh w-[84vw] max-w-[330px] flex-col bg-white shadow-2xl transition-transform duration-200 ease-out motion-reduce:transition-none sm:max-w-[370px] dark:border-r dark:border-ws-border dark:bg-ws-surface"
>
    {{-- Drawer Header: Close Button + Centered MNC Logo + Role Title + Blue Rule --}}
    <div class="relative shrink-0 px-6 pb-5 pt-5">
        <button
            x-ref="drawerCloseBtn"
            type="button"
            x-on:click="closeDrawer(true)"
            aria-label="Tutup menu"
            class="btn-interactive absolute right-3 top-3 inline-flex h-11 w-11 items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 hover:text-mnc-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-slate-400 dark:hover:bg-ws-hover dark:hover:text-sky-300 dark:focus-visible:ring-sky-400"
        >
            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="flex flex-col items-center pt-3 text-center">
            <img
                src="{{ asset('images/mnc-logo.png') }}"
                alt="MNC University"
                width="557"
                height="448"
                class="h-16 w-auto sm:h-20 dark:brightness-0 dark:invert"
            >
            <p class="mt-3 text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                {{ $navUser?->roleLabel() ?? 'Portal Ticketing' }}
            </p>
            <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">
                {{ $navUser?->name }} · {{ strtoupper($navUser?->username ?? 'USER') }}
            </p>
        </div>

        <div aria-hidden="true" class="mt-5 h-[1.5px] w-full bg-blue-600/80 dark:bg-sky-400/70"></div>
    </div>

    {{-- Scrollable Navigation List --}}
    <nav aria-label="Daftar fitur ERP" class="scrollbar-none flex-1 overflow-y-auto px-3 pb-6">
        <ul class="space-y-1">
            @foreach ($navItems as $item)
                @php
                    $badgeCount = (int) ($item['badge'] ?? 0);
                    $badgeDisplay = $badgeCount > 99 ? '99+' : (string) $badgeCount;
                    $badgeType = $item['badge_type'] ?? null;
                    $badgeLabel = $item['badge_label'] ?? null;
                    $accessibleLabel = $badgeCount > 0 && $badgeLabel
                        ? $item['label'].' ('.$badgeCount.' '.$badgeLabel.')'
                        : $item['label'];
                @endphp
                <li>
                    <a
                        href="{{ $item['route'] }}"
                        x-on:click="closeDrawer(false)"
                        aria-label="{{ $accessibleLabel }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="btn-interactive flex min-h-[50px] items-center gap-3.5 rounded-xl border-l-[3px] px-3.5 py-2.5 text-[15px] focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400 {{ $item['active'] ? 'border-mnc-navy bg-indigo-50/90 font-semibold text-mnc-navy dark:border-sky-400 dark:bg-sky-950/60 dark:text-sky-200' : 'border-transparent font-normal text-slate-800 hover:bg-slate-100/80 hover:text-mnc-navy dark:text-slate-200 dark:hover:bg-ws-hover dark:hover:text-sky-200' }}"
                    >
                        <span
                            aria-hidden="true"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $item['chip'] }}"
                        >
                            @if ($item['icon'] === 'dashboard')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="3" width="7" height="9" rx="1.5" />
                                    <rect x="14" y="3" width="7" height="5" rx="1.5" />
                                    <rect x="14" y="12" width="7" height="9" rx="1.5" />
                                    <rect x="3" y="16" width="7" height="5" rx="1.5" />
                                </svg>
                            @elseif ($item['icon'] === 'ticket')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v3a2 2 0 1 0 0 4v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3a2 2 0 1 0 0-4V7z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8" />
                                </svg>
                            @elseif ($item['icon'] === 'logs')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                                    <rect x="9" y="3" width="6" height="4" rx="1" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6M9 16h4" />
                                </svg>
                            @elseif ($item['icon'] === 'history')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.05 11a9 9 0 1 1 1.45 5.45M3 16v-5h5" />
                                </svg>
                            @elseif ($item['icon'] === 'notifications')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9" />
                                </svg>
                            @elseif ($item['icon'] === 'users')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                </svg>
                            @elseif ($item['icon'] === 'apps')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="4" width="8" height="7" rx="1.5" />
                                    <rect x="13" y="4" width="8" height="7" rx="1.5" />
                                    <rect x="3" y="13" width="8" height="7" rx="1.5" />
                                    <rect x="13" y="13" width="8" height="7" rx="1.5" />
                                </svg>
                            @elseif ($item['icon'] === 'create')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                                </svg>
                            @elseif ($item['icon'] === 'help')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9a2.5 2.5 0 0 1 4.9.8c0 1.6-2.4 2-2.4 3.4M12 17h.01" />
                                </svg>
                            @elseif ($item['icon'] === 'lock')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="4" y="11" width="16" height="9" rx="2" />
                                    <path stroke-linecap="round" d="M8 11V7a4 4 0 1 1 8 0v4" />
                                </svg>
                            @elseif ($item['icon'] === 'check-circle')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                                </svg>
                            @elseif ($item['icon'] === 'monitor')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="2" y="3" width="20" height="14" rx="2" />
                                    <path stroke-linecap="round" d="M8 21h8M12 17v4" />
                                </svg>
                            @elseif ($item['icon'] === 'approval')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9 2 2 4-4" />
                                </svg>
                            @endif
                        </span>

                        <span class="flex-1 truncate">{{ $item['label'] }}</span>

                        @if ($badgeCount > 0)
                            <span
                                data-nav-badge="{{ $badgeType }}"
                                aria-hidden="true"
                                class="ml-auto inline-flex h-5 min-w-[22px] shrink-0 items-center justify-center rounded-full bg-rose-700 px-1.5 font-mono text-[11px] font-semibold leading-none tabular-nums text-white dark:bg-rose-500 dark:text-slate-950"
                            >
                                {{ $badgeDisplay }}
                            </span>
                        @endif
                    </a>
                </li>
            @endforeach

            {{-- Collapsible Pengaturan Akun Group (matching reference screenshot) --}}
            <li class="pt-2">
                <button
                    type="button"
                    x-on:click="accountGroupOpen = !accountGroupOpen"
                    x-bind:aria-expanded="accountGroupOpen.toString()"
                    class="btn-interactive flex min-h-[50px] w-full items-center gap-3.5 rounded-xl border-l-[3px] border-transparent px-3.5 py-2.5 text-left text-[15px] text-slate-800 hover:bg-slate-100/80 hover:text-mnc-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-slate-200 dark:hover:bg-ws-hover dark:hover:text-sky-200 dark:focus-visible:ring-sky-400"
                >
                    <span
                        aria-hidden="true"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-200/80 text-slate-700 dark:bg-slate-800 dark:text-slate-300"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 0 0-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 0 0-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 0 0-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 0 0-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 0 0 1.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </span>
                    <span class="flex-1 truncate">Pengaturan Akun</span>
                    <svg
                        aria-hidden="true"
                        class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-200 dark:text-slate-400"
                        x-bind:class="{ 'rotate-180': accountGroupOpen }"
                        viewBox="0 0 20 20"
                        fill="currentColor"
                    >
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                    </svg>
                </button>

                <ul x-show="accountGroupOpen" x-cloak class="mt-1 space-y-0.5 pl-14 pr-2">
                    <li>
                        <a
                            href="{{ route('profile.show') }}"
                            x-on:click="closeDrawer(false)"
                            class="btn-interactive flex min-h-[42px] items-center gap-2.5 rounded-lg px-2.5 py-2 text-sm {{ request()->routeIs('profile.show') ? 'font-semibold text-mnc-navy dark:text-sky-300' : 'text-slate-700 hover:text-mnc-navy dark:text-slate-300 dark:hover:text-sky-200' }}"
                        >
                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-current"></span>
                            <span>Detail Profil</span>
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('profile.edit') }}"
                            x-on:click="closeDrawer(false)"
                            class="btn-interactive flex min-h-[42px] items-center gap-2.5 rounded-lg px-2.5 py-2 text-sm {{ request()->routeIs('profile.edit') ? 'font-semibold text-mnc-navy dark:text-sky-300' : 'text-slate-700 hover:text-mnc-navy dark:text-slate-300 dark:hover:text-sky-200' }}"
                        >
                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-current"></span>
                            <span>Edit Profil</span>
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('profile.edit') }}#update-password"
                            x-on:click="closeDrawer(false)"
                            class="btn-interactive flex min-h-[42px] items-center gap-2.5 rounded-lg px-2.5 py-2 text-sm text-slate-700 hover:text-mnc-navy dark:text-slate-300 dark:hover:text-sky-200"
                        >
                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-current"></span>
                            <span>Ubah Kata Sandi</span>
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Logout Item (matching reference screenshot red circular exit badge) --}}
            <li class="pt-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="btn-interactive flex min-h-[50px] w-full items-center gap-3.5 rounded-xl border-l-[3px] border-transparent px-3.5 py-2.5 text-left text-[15px] font-medium text-slate-800 hover:bg-rose-50 hover:text-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 dark:text-slate-200 dark:hover:bg-rose-950/50 dark:hover:text-rose-300 dark:focus-visible:ring-rose-400"
                    >
                        <span
                            aria-hidden="true"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white dark:bg-rose-500 dark:text-slate-950"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3-3 3-3m0 0-3-3m3 3H9" />
                            </svg>
                        </span>
                        <span class="truncate">Keluar</span>
                    </button>
                </form>
            </li>
        </ul>
    </nav>
</aside>
