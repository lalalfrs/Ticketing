@php
    $logMeta = $logs->map(function (\App\Models\ActivityLog $log): array {
        $resolvedRole = $log->user?->resolvedRole() ?? 'unknown';
        $roleBadge = $log->user?->roleBadgeLabel() ?? 'TIDAK TERCATAT';

        return [
            'id' => (int) $log->id,
            'role' => $resolvedRole,
            'group' => $log->actionFilterGroup(),
            'search' => mb_strtolower(trim(implode(' ', array_filter([
                $log->user?->name ?? 'Pengguna Terhapus',
                $log->user?->username ?? '',
                $roleBadge,
                $log->actionLabel(),
                $log->resolvedDescription(),
                $log->resolvedMethod(),
                $log->resolvedPath(),
                $log->route_name ?? '',
                $log->ip_address ?? '',
            ])))),
        ];
    })->values()->all();
@endphp

<x-app-layout title="Activity Logs">
    <x-slot name="header">
        <x-page-banner
            title="Activity Logs"
            subtitle="Pantau seluruh aktivitas pengguna dari semua role beserta route web yang dibuka, progres ticket, dan history ticket."
            badge="Administrator"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[40px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    ← Kembali ke Dashboard
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <div class="space-y-5">
        <section aria-labelledby="pilih-aktivitas-heading" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
            <h2 id="pilih-aktivitas-heading" class="text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                Pilih Aktivitas yang Ingin Dilihat
            </h2>

            <div class="mt-3.5 grid grid-cols-1 gap-3 md:grid-cols-3">
                <a
                    href="{{ route('admin.tickets.tracking') }}"
                    class="btn-interactive flex min-h-[68px] flex-col justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas/60 px-4 py-3 hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover"
                >
                    <span class="text-sm font-semibold text-mnc-navy dark:text-sky-300">Progres Ticket</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Lihat semua progres ticket yang ada</span>
                </a>

                <div
                    aria-current="page"
                    class="flex min-h-[68px] flex-col justify-center rounded-xl bg-mnc-navy px-4 py-3 text-white dark:bg-mnc-blue"
                >
                    <span class="text-sm font-semibold text-white">Log Aktivitas Semua Role &amp; Route</span>
                    <span class="mt-0.5 text-xs text-sky-200 dark:text-blue-100">Sedang ditampilkan di bawah</span>
                </div>

                <a
                    href="{{ route('admin.tickets.history') }}"
                    class="btn-interactive flex min-h-[68px] flex-col justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas/60 px-4 py-3 hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover"
                >
                    <span class="text-sm font-semibold text-mnc-navy dark:text-sky-300">History Ticket</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Lihat seluruh ticket yang pernah dibuat</span>
                </a>
            </div>
        </section>

        <section
            x-data="{
                items: @js($logMeta),
                roleFilter: 'all',
                actionFilter: 'all',
                searchQuery: '',
                matches(id) {
                    const item = this.items.find((row) => row.id === id);
                    if (!item) return false;
                    if (this.roleFilter !== 'all' && item.role !== this.roleFilter) return false;
                    if (this.actionFilter !== 'all' && item.group !== this.actionFilter) return false;
                    const q = this.searchQuery.trim().toLowerCase();
                    return !q || item.search.includes(q);
                },
                get visibleCount() {
                    const q = this.searchQuery.trim().toLowerCase();
                    return this.items.filter((item) => {
                        const matchesRole = this.roleFilter === 'all' || item.role === this.roleFilter;
                        const matchesAction = this.actionFilter === 'all' || item.group === this.actionFilter;
                        return matchesRole && matchesAction && (!q || item.search.includes(q));
                    }).length;
                },
                resetFilters() {
                    this.roleFilter = 'all';
                    this.actionFilter = 'all';
                    this.searchQuery = '';
                }
            }"
            aria-labelledby="log-semua-aktivitas-heading"
            class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
        >
            <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 id="log-semua-aktivitas-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                            Riwayat Aktivitas Seluruh Role &amp; Route Web
                        </h2>
                        <span
                            class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300"
                            x-text="visibleCount"
                        >
                            {{ $logs->count() }}
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                        Mencakup Aktivitas Login dan Logout User, route web yang dibuka, serta tindakan dari role Admin, Staff, Kepala Staff IT, dan Kepala KSR.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-1 rounded-xl bg-ws-surface p-1 dark:bg-ws-canvas" role="tablist" aria-label="Filter role pengguna">
                    @foreach ([
                        ['key' => 'all', 'label' => 'Semua Role'],
                        ['key' => \App\Models\User::ROLE_ADMIN, 'label' => 'Admin'],
                        ['key' => \App\Models\User::ROLE_STAFF, 'label' => 'Staff'],
                        ['key' => \App\Models\User::ROLE_HEAD_OF_IT, 'label' => 'Kepala Staff IT'],
                        ['key' => \App\Models\User::ROLE_DEWAN, 'label' => 'Kepala KSR'],
                    ] as $tab)
                        <button
                            type="button"
                            role="tab"
                            x-on:click="roleFilter = '{{ $tab['key'] }}'"
                            x-bind:aria-selected="(roleFilter === '{{ $tab['key'] }}').toString()"
                            x-bind:class="roleFilter === '{{ $tab['key'] }}'
                                ? 'bg-amber-400 text-slate-950 font-semibold'
                                : 'text-slate-300 hover:text-white'"
                            class="btn-interactive min-h-[36px] rounded-lg px-3 py-1 text-xs focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                        >
                            {{ $tab['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="relative flex-1">
                    <label for="activity-log-search" class="sr-only">Cari catatan aktivitas pengguna</label>
                    <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500 dark:text-slate-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                        </svg>
                    </span>
                    <input
                        id="activity-log-search"
                        type="search"
                        x-model="searchQuery"
                        autocomplete="off"
                        placeholder="Cari nama, username, role, aksi, route web, path, atau alamat IP..."
                        class="h-11 w-full rounded-xl border border-[#C9DAF5] bg-white pl-9 pr-3 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:outline-none focus:ring-1 focus:ring-mnc-blue dark:border-[#243B64] dark:bg-[#0B1325] dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter jenis aktivitas">
                    @foreach ([
                        ['key' => 'all', 'label' => 'Semua'],
                        ['key' => 'login', 'label' => 'Login'],
                        ['key' => 'logout', 'label' => 'Logout'],
                        ['key' => 'visit', 'label' => 'Buka Halaman'],
                        ['key' => 'action', 'label' => 'Aksi & Perubahan'],
                    ] as $actionTab)
                        <button
                            type="button"
                            x-on:click="actionFilter = '{{ $actionTab['key'] }}'"
                            x-bind:aria-pressed="(actionFilter === '{{ $actionTab['key'] }}').toString()"
                            x-bind:class="actionFilter === '{{ $actionTab['key'] }}'
                                ? 'border-mnc-navy bg-mnc-navy text-white dark:border-sky-400 dark:bg-sky-400 dark:text-slate-950'
                                : 'border-[#C9DAF5] bg-white text-slate-700 hover:border-mnc-blue dark:border-[#243B64] dark:bg-[#0B1325] dark:text-slate-200 dark:hover:border-sky-400'"
                            class="btn-interactive min-h-[40px] rounded-xl border px-3 py-1.5 text-xs font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                        >
                            {{ $actionTab['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            @if ($logs->isEmpty())
                <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Belum ada catatan aktivitas pengguna yang tersimpan.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Setiap aktivitas login, logout, pembukaan halaman, dan perubahan data dari seluruh role akan tercatat otomatis di sini.
                    </p>
                </div>
            @else
                <div
                    x-show="visibleCount === 0"
                    x-cloak
                    class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]"
                >
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Tidak ada catatan aktivitas yang sesuai dengan filter saat ini.
                    </p>
                    <button
                        type="button"
                        x-on:click="resetFilters()"
                        class="btn-interactive mt-3 inline-flex min-h-[40px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300"
                    >
                        Reset Filter
                    </button>
                </div>

                <div class="mt-4 space-y-3 md:hidden">
                    @foreach ($logs as $log)
                        <article
                            x-show="matches({{ (int) $log->id }})"
                            class="rounded-xl border border-[#D6E2F5] bg-white p-4 dark:border-[#22365A] dark:bg-[#0B1325]"
                        >
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">
                                        {{ $log->user?->name ?? 'Pengguna Terhapus' }}
                                    </p>
                                    <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                        <span class="font-mono text-[11px] text-slate-500 dark:text-slate-400">
                                            {{ $log->user?->username ?? '-' }}
                                        </span>
                                        <span class="rounded-full border border-ws-light-border bg-ws-light-canvas px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-mnc-navy dark:border-ws-border dark:bg-ws-surface dark:text-sky-300">
                                            {{ $log->user?->roleBadgeLabel() ?? 'TIDAK TERCATAT' }}
                                        </span>
                                    </div>
                                </div>
                                <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $log->actionBadgeClass() }}">
                                    {{ $log->actionLabel() }}
                                </span>
                            </div>

                            <p class="mt-2.5 text-xs leading-relaxed text-slate-800 dark:text-slate-200">
                                {{ $log->resolvedDescription() }}
                            </p>

                            <div class="mt-2.5 rounded-lg border border-ws-light-border bg-ws-light-canvas/70 px-3 py-2 dark:border-ws-border dark:bg-ws-surface">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="rounded bg-slate-900 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-white dark:bg-sky-400 dark:text-slate-950">
                                        {{ $log->resolvedMethod() }}
                                    </span>
                                    <span class="break-all font-mono text-[11px] font-medium text-mnc-navy dark:text-sky-300">
                                        {{ $log->resolvedPath() }}
                                    </span>
                                </div>
                                @if ($log->route_name)
                                    <p class="mt-1 break-all font-mono text-[10px] text-slate-500 dark:text-slate-400">
                                        Route: {{ $log->route_name }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 font-mono text-[11px] text-slate-500 dark:text-slate-400">
                                <span>IP: {{ $log->ip_address ?? '-' }}</span>
                                <span class="tabular-nums">{{ $log->created_at?->locale('id')->translatedFormat('d F Y, H:i:s') }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div
                    x-show="visibleCount > 0"
                    class="mt-4 hidden overflow-hidden rounded-xl border border-[#D6E2F5] bg-white md:block dark:border-[#22365A] dark:bg-[#0B1325]"
                >
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left text-sm">
                            <thead>
                                <tr class="border-b border-ws-light-border bg-ws-light-canvas/80 text-xs font-semibold uppercase tracking-wider text-slate-600 dark:border-ws-border dark:bg-ws-surface dark:text-slate-300">
                                    <th scope="col" class="px-4 py-3">Pengguna &amp; Role</th>
                                    <th scope="col" class="px-4 py-3">Aktivitas</th>
                                    <th scope="col" class="px-4 py-3">Route Web</th>
                                    <th scope="col" class="px-4 py-3">Alamat IP</th>
                                    <th scope="col" class="px-4 py-3">Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-ws-light-border dark:divide-ws-border">
                                @foreach ($logs as $log)
                                    <tr
                                        x-show="matches({{ (int) $log->id }})"
                                        class="align-top hover:bg-ws-light-hover/60 dark:hover:bg-ws-hover/60"
                                    >
                                        <td class="px-4 py-3">
                                            <p class="font-semibold text-slate-900 dark:text-slate-100">
                                                {{ $log->user?->name ?? 'Pengguna Terhapus' }}
                                            </p>
                                            <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                                <span class="font-mono text-xs text-slate-500 dark:text-slate-400">
                                                    {{ $log->user?->username ?? '-' }}
                                                </span>
                                                <span class="inline-flex rounded-full border border-ws-light-border bg-ws-light-canvas px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-mnc-navy dark:border-ws-border dark:bg-ws-surface dark:text-sky-300">
                                                    {{ $log->user?->roleBadgeLabel() ?? 'TIDAK TERCATAT' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $log->actionBadgeClass() }}">
                                                {{ $log->actionLabel() }}
                                            </span>
                                            <p class="mt-1.5 max-w-xs text-xs leading-relaxed text-slate-700 dark:text-slate-200">
                                                {{ $log->resolvedDescription() }}
                                            </p>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="rounded bg-slate-900 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-white dark:bg-sky-400 dark:text-slate-950">
                                                    {{ $log->resolvedMethod() }}
                                                </span>
                                                <span class="max-w-xs break-all font-mono text-xs font-medium text-mnc-navy dark:text-sky-300">
                                                    {{ $log->resolvedPath() }}
                                                </span>
                                            </div>
                                            @if ($log->route_name)
                                                <p class="mt-1 font-mono text-[11px] text-slate-500 dark:text-slate-400">
                                                    {{ $log->route_name }}
                                                </p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 font-mono text-xs text-slate-700 dark:text-slate-300">
                                            {{ $log->ip_address ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 font-mono text-xs tabular-nums text-slate-700 dark:text-slate-300">
                                            {{ $log->created_at?->locale('id')->translatedFormat('d F Y, H:i:s') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
