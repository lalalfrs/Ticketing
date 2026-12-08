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
    aria-label="Navigasi Workspace Staff"
    x-bind:class="{
        'translate-x-0': mobileDrawerOpen,
        '-translate-x-full lg:translate-x-0': !mobileDrawerOpen,
        'lg:w-60': sidebarOpen,
        'lg:w-16': !sidebarOpen
    }"
    class="fixed inset-y-0 left-0 z-50 flex w-60 shrink-0 flex-col border-r border-ws-light-border bg-white transition-[width,transform] duration-150 ease-out motion-reduce:transition-none lg:sticky lg:top-0 lg:z-30 lg:h-dvh dark:border-ws-border dark:bg-ws-surface"
>
    {{-- Sidebar Header: MNC University logo + subtle collapse icon button --}}
    <div
        class="flex h-14 shrink-0 items-center border-b border-ws-light-border px-3 dark:border-ws-border"
        x-bind:class="sidebarOpen ? 'justify-between gap-2' : 'justify-center'"
    >
        <a
            href="{{ route('dashboard') }}"
            aria-label="Beranda Portal ERP MNC University"
            class="inline-flex min-w-0 items-center gap-2.5 rounded-ws-md p-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
            x-show="sidebarOpen"
        >
            <img
                src="{{ asset('images/mnc-logo.png') }}"
                alt="MNC University"
                width="557"
                height="448"
                class="h-7 w-auto shrink-0 dark:brightness-0 dark:invert"
            >
            <span class="truncate text-sm font-semibold tracking-tight text-mnc-navy dark:text-slate-100">
                MNC University
            </span>
        </a>

        {{-- Desktop collapse / expand icon button next to logo --}}
        <button
            id="sidebar-burger-btn"
            type="button"
            x-on:click="toggleSidebar()"
            x-bind:aria-expanded="sidebarOpen.toString()"
            aria-controls="erp-sidebar"
            x-bind:aria-label="sidebarOpen ? 'Ciutkan sidebar' : 'Bentangkan sidebar'"
            x-bind:title="sidebarOpen ? 'Ciutkan sidebar' : 'Bentangkan sidebar'"
            class="btn-interactive hidden h-8 w-8 shrink-0 items-center justify-center rounded-ws-md text-slate-500 hover:bg-ws-light-hover hover:text-mnc-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue lg:inline-flex dark:text-slate-400 dark:hover:bg-ws-hover dark:hover:text-sky-300 dark:focus-visible:ring-sky-400"
        >
            <svg
                aria-hidden="true"
                class="h-4 w-4"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <rect x="3" y="4" width="18" height="16" rx="2" />
                <path stroke-linecap="round" d="M9 4v16" />
                <path
                    x-show="sidebarOpen"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="m15 10-2 2 2 2"
                />
                <path
                    x-show="!sidebarOpen"
                    x-cloak
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="m13 10 2 2-2 2"
                />
            </svg>
        </button>

        {{-- Mobile close drawer button --}}
        <button
            type="button"
            x-on:click="mobileDrawerOpen = false"
            aria-label="Tutup menu"
            class="btn-interactive inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-ws-md text-slate-500 hover:bg-ws-light-hover hover:text-mnc-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue lg:hidden dark:text-slate-400 dark:hover:bg-ws-hover dark:hover:text-sky-300 dark:focus-visible:ring-sky-400"
        >
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Compact Navigation with previous per-feature icon color tones --}}
    @php
        $workspaceLinks = [
            [
                'label' => 'Dashboard',
                'route' => route('dashboard'),
                'active' => request()->routeIs('dashboard'),
                'icon' => 'dashboard',
                'chip' => 'bg-indigo-50 text-mnc-navy dark:bg-[#1D4ED8]/20 dark:text-sky-300',
            ],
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
            ],
        ];

        $supportLinks = [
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
                'active' => request()->routeIs('staff.account.*', 'profile.*'),
                'icon' => 'account',
                'chip' => 'bg-emerald-50 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300',
            ],
        ];
    @endphp

    <nav aria-label="Navigasi Utama Staff" class="scrollbar-none flex-1 space-y-5 overflow-y-auto px-2.5 py-4">
        <div>
            <p
                x-show="sidebarOpen"
                class="mb-1.5 px-2.5 text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400"
            >
                Workspace
            </p>
            <ul class="space-y-1">
                @foreach ($workspaceLinks as $item)
                    <li>
                        <a
                            href="{{ $item['route'] }}"
                            aria-label="{{ $item['label'] }}"
                            title="{{ $item['label'] }}"
                            @if ($item['active']) aria-current="page" @endif
                            x-bind:class="sidebarOpen ? 'px-2.5 justify-start' : 'px-0 justify-center'"
                            class="btn-interactive relative flex min-h-[38px] items-center gap-2.5 rounded-ws-md py-1.5 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400 {{ $item['active'] ? 'bg-[#0F2A6B]/10 font-medium text-mnc-navy dark:bg-[#1D4ED8]/20 dark:text-sky-200' : 'text-slate-700 hover:bg-ws-light-hover hover:text-mnc-navy dark:text-slate-300 dark:hover:bg-ws-hover dark:hover:text-slate-100' }}"
                        >
                            @if ($item['active'])
                                <span
                                    aria-hidden="true"
                                    class="absolute inset-y-1.5 left-0 w-0.5 rounded-r bg-mnc-navy dark:bg-sky-400"
                                ></span>
                            @endif

                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-ws-md {{ $item['chip'] }}">
                                @if ($item['icon'] === 'dashboard')
                                    <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                                    </svg>
                                @elseif ($item['icon'] === 'create')
                                    <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                                    </svg>
                                @elseif ($item['icon'] === 'history')
                                    <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.05 11a9 9 0 1 1 1.45 5.45M3 16v-5h5" />
                                    </svg>
                                @elseif ($item['icon'] === 'notifications')
                                    <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9" />
                                    </svg>
                                @endif
                            </span>

                            <span x-show="sidebarOpen" class="truncate">{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="border-t border-ws-light-border pt-4 dark:border-ws-border">
            <p
                x-show="sidebarOpen"
                class="mb-1.5 px-2.5 text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400"
            >
                Bantuan &amp; Akun
            </p>
            <ul class="space-y-1">
                @foreach ($supportLinks as $item)
                    <li>
                        <a
                            href="{{ $item['route'] }}"
                            aria-label="{{ $item['label'] }}"
                            title="{{ $item['label'] }}"
                            @if ($item['active']) aria-current="page" @endif
                            x-bind:class="sidebarOpen ? 'px-2.5 justify-start' : 'px-0 justify-center'"
                            class="btn-interactive relative flex min-h-[38px] items-center gap-2.5 rounded-ws-md py-1.5 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400 {{ $item['active'] ? 'bg-[#0F2A6B]/10 font-medium text-mnc-navy dark:bg-[#1D4ED8]/20 dark:text-sky-200' : 'text-slate-700 hover:bg-ws-light-hover hover:text-mnc-navy dark:text-slate-300 dark:hover:bg-ws-hover dark:hover:text-slate-100' }}"
                        >
                            @if ($item['active'])
                                <span
                                    aria-hidden="true"
                                    class="absolute inset-y-1.5 left-0 w-0.5 rounded-r bg-mnc-navy dark:bg-sky-400"
                                ></span>
                            @endif

                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-ws-md {{ $item['chip'] }}">
                                @if ($item['icon'] === 'help')
                                    <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                        <circle cx="12" cy="12" r="9" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9a2.5 2.5 0 0 1 4.9.8c0 1.6-2.4 2-2.4 3.4M12 17h.01" />
                                    </svg>
                                @elseif ($item['icon'] === 'account')
                                    <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                        <circle cx="12" cy="8" r="4" />
                                        <path stroke-linecap="round" d="M4 20c1.8-3.5 5-5 8-5s6.2 1.5 8 5" />
                                    </svg>
                                @endif
                            </span>

                            <span x-show="sidebarOpen" class="truncate">{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>

    {{-- Collapsed logo mark at bottom when icon-only --}}
    <div
        x-show="!sidebarOpen"
        x-cloak
        class="hidden items-center justify-center border-t border-ws-light-border py-3 lg:flex dark:border-ws-border"
    >
        <img
            src="{{ asset('images/mnc-logo.png') }}"
            alt="MNC University"
            width="557"
            height="448"
            class="h-6 w-auto opacity-85 dark:brightness-0 dark:invert"
        >
    </div>
</aside>
