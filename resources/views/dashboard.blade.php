@php
    $currentUser = Auth::user();
    $isAdmin = $currentUser->isAdmin();
    $isStaff = $currentUser->isStaff();
    $isHeadOfIt = $currentUser->isHeadOfIt();
    $roleLabel = $currentUser->roleLabel();
    $roleWelcomeNote = match (true) {
        $isAdmin => 'Pantau progres ticket, lihat aktivitas login dan logout pengguna, kelola history ticket, kirim notifikasi tindak lanjut, dan atur akun pengguna dari satu tempat.',
        $isStaff => 'Ajukan ticket layanan, pantau status dan detail ticket pribadi, baca notifikasi, dan kelola kata sandi akun Anda.',
        $isHeadOfIt => 'Kelola persetujuan ticket masuk dan pantau status pengerjaan seluruh tugas yang sudah disetujui Kepala KSR.',
        default => 'Berikut ringkasan jadwal, presensi, dan akses cepat modul akademik Anda untuk semester aktif.',
    };
@endphp

<x-app-layout title="Dashboard">
    @if ($isAdmin)
        <x-slot name="header">
            <x-page-banner
                :title="'Selamat Datang, '.$currentUser->name.'!'"
                :subtitle="$roleWelcomeNote"
                :badge="$roleLabel"
                :meta="'ID: '.strtoupper($currentUser->username)"
            />
        </x-slot>

        <div class="space-y-8 lg:space-y-10">
            <section aria-label="Ringkasan Fitur Ticketing Admin" class="grid grid-cols-1 gap-px overflow-hidden rounded-md border border-line bg-line sm:grid-cols-2 xl:grid-cols-4 dark:border-slate-800 dark:bg-slate-800">
                <x-stat-tile status="amber" label="Ticket in progress" :value="$adminStats['in_progress_tickets'] ?? 0" caption="Masih dalam pengerjaan" action="Buka Ticket Tracking" :href="route('admin.tickets.tracking')" />
                <x-stat-tile status="emerald" label="Ticket selesai" :value="$adminStats['completed_tickets'] ?? 0" caption="Tersimpan di history" action="Buka History Ticket" :href="route('admin.tickets.history')" />
                <x-stat-tile label="Notifikasi terkirim" :value="$adminStats['total_notifications'] ?? 0" caption="Push notifikasi ke pengguna" action="Kelola notifikasi" :href="route('admin.notifications.index')" />
                <x-stat-tile label="Pengguna terdaftar" :value="$adminStats['total_users'] ?? 0" caption="Akun aktif" action="Kelola pengguna" :href="route('admin.users.index')" />
            </section>

            {{-- Ticket Tracking Terbaru --}}
            <section aria-labelledby="progres-terbaru-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-3 border-b border-line pb-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">
                    <div>
                        <h2 id="progres-terbaru-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            Progres Ticket Terbaru
                        </h2>
                        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                            Ringkasan ticket terbaru dari fitur Ticket Tracking.
                        </p>
                    </div>
                    <a
                        href="{{ route('admin.tickets.tracking') }}"
                        class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                    >
                        Kelola Ticket Tracking
                    </a>
                </div>

                @if (($recentTickets ?? collect())->isEmpty())
                    <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                        <p class="text-sm font-medium text-ink dark:text-slate-100">
                            Belum ada ticket yang tercatat saat ini.
                        </p>
                    </div>
                @else
                    <div class="mt-5 space-y-3">
                        @foreach ($recentTickets as $ticket)
                            <div class="flex flex-col gap-3 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-semibold text-primary dark:text-sky-300">{{ $ticket->ticket_code }}</span>
                                        <span class="rounded-sm border px-2 py-0.5 text-xs font-semibold {{ $ticket->workStatusBadgeClass() }}">
                                            {{ $ticket->isCompleted() ? 'Selesai' : ($ticket->isInProgress() ? 'In Progress' : $ticket->workStatusLabel()) }}
                                        </span>
                                    </div>
                                    <p class="mt-1 truncate text-sm font-semibold text-ink dark:text-white">{{ $ticket->title }}</p>
                                    @if ($ticket->progress_note)
                                        <p class="mt-0.5 truncate text-xs text-slate-600 dark:text-slate-300">{{ $ticket->progress_note }}</p>
                                    @endif
                                </div>

                                <a
                                    href="{{ $ticket->isCompleted() ? route('admin.tickets.show', $ticket) : route('admin.tickets.tracking') }}"
                                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-slate-500 bg-white px-3.5 py-2 text-xs font-semibold text-ink hover:bg-subtle dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-700"
                                >
                                    {{ $ticket->isCompleted() ? 'Lihat Detail' : ($ticket->isInProgress() ? 'Update Progress' : 'Lihat Status') }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- 2 Side-by-Side Panels: Activity Logs + Manajemen Notifikasi --}}
            <section aria-label="Ringkasan Aktivitas dan Notifikasi" class="grid grid-cols-1 gap-6 lg:grid-cols-2 lg:gap-8">
                <div class="flex flex-col justify-between rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
                    <div>
                        <div class="flex items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
                            <h2 class="text-lg font-semibold text-ink dark:text-white">Aktivitas Login &amp; Logout Terbaru</h2>
                            <a
                                href="{{ route('admin.activity-logs.index') }}"
                                class="text-xs font-semibold text-primary hover:underline dark:text-sky-300"
                            >
                                Lihat Semua
                            </a>
                        </div>

                        @if (($recentLogs ?? collect())->isEmpty())
                            <p class="mt-5 rounded-md border border-line bg-subtle p-5 text-center text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-300">
                                Belum ada catatan aktivitas login atau logout user.
                            </p>
                        @else
                            <ul class="mt-4 divide-y divide-line dark:divide-slate-800">
                                @foreach ($recentLogs as $log)
                                    <li class="flex items-center justify-between gap-3 py-3">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-medium text-ink dark:text-white">{{ $log->user?->name ?? 'Pengguna Terhapus' }}</p>
                                            <p class="text-xs text-slate-600 dark:text-slate-300">{{ $log->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}</p>
                                        </div>
                                        <span class="shrink-0 rounded-sm border px-2 py-0.5 text-xs font-semibold {{ $log->action === \App\Models\ActivityLog::ACTION_LOGIN ? 'border-emerald-600/50 bg-emerald-50 text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200' : 'border-slate-400 bg-slate-100 text-slate-800 dark:border-slate-500 dark:bg-slate-700 dark:text-slate-100' }}">
                                            {{ $log->action === \App\Models\ActivityLog::ACTION_LOGIN ? 'Login' : 'Logout' }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col justify-between rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
                    <div>
                        <div class="flex items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
                            <h2 class="text-lg font-semibold text-ink dark:text-white">Notifikasi Terbaru</h2>
                            <a
                                href="{{ route('admin.notifications.index') }}"
                                class="text-xs font-semibold text-primary hover:underline dark:text-sky-300"
                            >
                                Kelola Notifikasi
                            </a>
                        </div>

                        @if (($recentNotifications ?? collect())->isEmpty())
                            <p class="mt-5 rounded-md border border-line bg-subtle p-5 text-center text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-300">
                                Belum ada notifikasi yang dikirimkan.
                            </p>
                        @else
                            <ul class="mt-4 divide-y divide-line dark:divide-slate-800">
                                @foreach ($recentNotifications as $notification)
                                    <li class="py-3">
                                        <p class="text-xs font-semibold text-primary dark:text-sky-300">
                                            {{ $notification->ticket?->ticket_code ?? 'Projek Terhapus' }}
                                        </p>
                                        <p class="mt-0.5 line-clamp-2 text-sm text-ink dark:text-white">{{ $notification->message }}</p>
                                        <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">{{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </section>

            {{-- Akses Cepat Fitur Admin --}}
            <section aria-label="Akses Cepat Fitur Admin" class="grid grid-cols-1 gap-px overflow-hidden rounded-md border border-line bg-line sm:grid-cols-2 lg:grid-cols-3 dark:border-slate-800 dark:bg-slate-800">
                <a href="{{ route('admin.tickets.tracking') }}" class="flex min-h-[72px] flex-col justify-center bg-white p-4 transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary dark:bg-slate-900 dark:hover:bg-slate-800/70">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Ticket Tracking</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Pantau &amp; perbarui progres</span>
                </a>
                <a href="{{ route('admin.activity-logs.index') }}" class="flex min-h-[72px] flex-col justify-center bg-white p-4 transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary dark:bg-slate-900 dark:hover:bg-slate-800/70">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Activity Logs</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Log login &amp; logout user</span>
                </a>
                <a href="{{ route('admin.tickets.history') }}" class="flex min-h-[72px] flex-col justify-center bg-white p-4 transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary dark:bg-slate-900 dark:hover:bg-slate-800/70">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">History Ticket</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Lihat &amp; hapus history</span>
                </a>
                <a href="{{ route('admin.notifications.index') }}" class="flex min-h-[72px] flex-col justify-center bg-white p-4 transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary dark:bg-slate-900 dark:hover:bg-slate-800/70">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Manajemen Notifikasi</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Push &amp; hapus notifikasi</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex min-h-[72px] flex-col justify-center bg-white p-4 transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary dark:bg-slate-900 dark:hover:bg-slate-800/70">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Manajemen Pengguna</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Tambah &amp; hapus akun</span>
                </a>
                <a href="{{ route('applications.index') }}" class="flex min-h-[72px] flex-col justify-center bg-white p-4 transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary dark:bg-slate-900 dark:hover:bg-slate-800/70">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Manajemen Aplikasi</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Kelola daftar aplikasi ticket</span>
                </a>
            </section>
        </div>
    @elseif ($isStaff)
        @php
            $staffTicketsPayload = ($staffTickets ?? collect())
                ->map(function (\App\Models\Ticket $ticket): array {
                    $filterGroup = match (true) {
                        $ticket->isCompleted() => 'completed',
                        $ticket->isInProgress() || $ticket->isNotStarted() => 'in_progress',
                        $ticket->isPendingApproval() || $ticket->isApprovedByItHead() => 'pending',
                        default => 'rejected',
                    };

                    $statusTone = match ($filterGroup) {
                        'completed' => 'emerald',
                        'in_progress' => 'amber',
                        'pending' => 'sky',
                        default => 'rose',
                    };

                    return [
                        'id' => (int) $ticket->id,
                        'code' => (string) $ticket->ticket_code,
                        'category' => (string) ($ticket->service_category ?: 'Umum'),
                        'application' => (string) ($ticket->resolvedApplicationName() ?? ''),
                        'title' => (string) $ticket->title,
                        'status_label' => $ticket->workStatusLabel(),
                        'filter_group' => $filterGroup,
                        'tone' => $statusTone,
                        'created_at' => $ticket->created_at?->locale('id')->translatedFormat('d M Y, H:i') ?? '-',
                        'detail_url' => route('staff.tickets.show', $ticket),
                    ];
                })
                ->values()
                ->all();
        @endphp

        <div
            x-data="{
                tickets: @js($staffTicketsPayload),
                statusFilter: @js($staffInitialStatus ?? 'all'),
                searchQuery: @js($staffInitialQuery ?? ''),
                setFilter(filter) {
                    this.statusFilter = filter;
                },
                toggleKpiFilter(filter) {
                    this.statusFilter = this.statusFilter === filter ? 'all' : filter;
                },
                resetFilters() {
                    this.statusFilter = 'all';
                    this.searchQuery = '';
                    window.dispatchEvent(new CustomEvent('staff-ticket-search-sync', { detail: '' }));
                },
                get filteredTickets() {
                    const keyword = this.searchQuery.trim().toLowerCase();
                    return this.tickets.filter((item) => {
                        const matchesStatus = this.statusFilter === 'all' || item.filter_group === this.statusFilter;
                        if (!matchesStatus) {
                            return false;
                        }
                        if (!keyword) {
                            return true;
                        }
                        const haystack = (item.code + ' ' + item.title + ' ' + item.category + ' ' + item.application + ' ' + item.status_label).toLowerCase();
                        return haystack.includes(keyword);
                    });
                },
                countByGroup(group) {
                    if (group === 'all') {
                        return this.tickets.length;
                    }
                    return this.tickets.filter((item) => item.filter_group === group).length;
                },
            }"
            x-on:staff-ticket-search.window="searchQuery = $event.detail"
        >
            {{-- Compact Page Header (No Hero Banner) --}}
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-lg font-semibold text-mnc-navy dark:text-slate-100">
                        Dashboard
                    </h1>
                    <span class="inline-flex items-center rounded-ws-md border border-ws-light-border bg-white px-2.5 py-0.5 text-xs font-medium text-mnc-navy dark:border-ws-border dark:bg-ws-surface dark:text-sky-300">
                        {{ $roleLabel }}
                    </span>
                </div>

                <a
                    href="{{ route('staff.tickets.create') }}"
                    class="btn-interactive inline-flex min-h-[38px] items-center justify-center gap-1.5 rounded-ws-md bg-amber-500 px-3.5 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-ws-canvas"
                >
                    <span aria-hidden="true">+</span>
                    <span>Buat Ticket Baru</span>
                </a>
            </div>

            {{-- 4-Column Metric Strip (Clickable Filter Cards) --}}
            <section aria-label="Ringkasan Metrik Ticket" class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <button
                    type="button"
                    x-on:click="toggleKpiFilter('pending')"
                    x-bind:aria-pressed="(statusFilter === 'pending').toString()"
                    x-bind:class="statusFilter === 'pending'
                        ? 'border-mnc-blue bg-ws-light-hover dark:border-sky-400 dark:bg-[#172554]/50'
                        : 'border-ws-light-border bg-white hover:bg-ws-light-hover/70 dark:border-ws-border dark:bg-ws-surface dark:hover:bg-ws-hover'"
                    class="btn-interactive rounded-ws-lg border p-4 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 dark:text-slate-400">
                            <span aria-hidden="true" class="h-2 w-2 rounded-full bg-sky-500 dark:bg-sky-400"></span>
                            <span>Menunggu Approval</span>
                        </span>
                        <span
                            x-show="statusFilter === 'pending'"
                            x-cloak
                            class="rounded bg-[#0F2A6B]/10 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-mnc-navy dark:bg-sky-400/15 dark:text-sky-300"
                        >
                            Aktif
                        </span>
                    </div>
                    <p class="mt-1 font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                        {{ $staffStats['pending_approval'] ?? 0 }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        Sedang diajukan ke Kepala IT / KSR
                    </p>
                </button>

                <button
                    type="button"
                    x-on:click="toggleKpiFilter('in_progress')"
                    x-bind:aria-pressed="(statusFilter === 'in_progress').toString()"
                    x-bind:class="statusFilter === 'in_progress'
                        ? 'border-mnc-blue bg-ws-light-hover dark:border-sky-400 dark:bg-[#172554]/50'
                        : 'border-ws-light-border bg-white hover:bg-ws-light-hover/70 dark:border-ws-border dark:bg-ws-surface dark:hover:bg-ws-hover'"
                    class="btn-interactive rounded-ws-lg border p-4 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 dark:text-slate-400">
                            <span aria-hidden="true" class="h-2 w-2 rounded-full bg-amber-500"></span>
                            <span>Sedang Dikerjakan</span>
                        </span>
                        <span
                            x-show="statusFilter === 'in_progress'"
                            x-cloak
                            class="rounded bg-[#0F2A6B]/10 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-mnc-navy dark:bg-sky-400/15 dark:text-sky-300"
                        >
                            Aktif
                        </span>
                    </div>
                    <p class="mt-1 font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                        {{ $staffStats['in_progress'] ?? 0 }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        Ticket aktif dalam pengerjaan tim IT
                    </p>
                </button>

                <button
                    type="button"
                    x-on:click="toggleKpiFilter('completed')"
                    x-bind:aria-pressed="(statusFilter === 'completed').toString()"
                    x-bind:class="statusFilter === 'completed'
                        ? 'border-mnc-blue bg-ws-light-hover dark:border-sky-400 dark:bg-[#172554]/50'
                        : 'border-ws-light-border bg-white hover:bg-ws-light-hover/70 dark:border-ws-border dark:bg-ws-surface dark:hover:bg-ws-hover'"
                    class="btn-interactive rounded-ws-lg border p-4 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 dark:text-slate-400">
                            <span aria-hidden="true" class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            <span>Selesai</span>
                        </span>
                        <span
                            x-show="statusFilter === 'completed'"
                            x-cloak
                            class="rounded bg-[#0F2A6B]/10 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-mnc-navy dark:bg-sky-400/15 dark:text-sky-300"
                        >
                            Aktif
                        </span>
                    </div>
                    <p class="mt-1 font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                        {{ $staffStats['completed'] ?? 0 }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        Tersimpan di history ticket pribadi
                    </p>
                </button>

                <a
                    href="{{ route('staff.notifications.index') }}"
                    class="btn-interactive block rounded-ws-lg border border-ws-light-border bg-white p-4 text-left hover:bg-ws-light-hover/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 dark:text-slate-400">
                            <span aria-hidden="true" class="h-2 w-2 rounded-full bg-orange-500 dark:bg-orange-400"></span>
                            <span>Notifikasi</span>
                        </span>
                    </div>
                    <p class="mt-1 font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                        {{ $staffStats['notifications'] ?? 0 }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        Pembaruan keputusan dan status
                    </p>
                </a>
            </section>

            {{-- Active Tickets Data Table (Above the Fold) --}}
            <section
                aria-labelledby="staff-active-tickets-heading"
                class="overflow-hidden rounded-ws-lg border border-ws-light-border bg-white dark:border-ws-border dark:bg-ws-surface"
            >
                {{-- Table Section Header & Toolbar --}}
                <div class="flex flex-col gap-3 border-b border-ws-light-border px-4 py-3.5 dark:border-ws-border">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <h2
                                id="staff-active-tickets-heading"
                                class="text-xs font-medium uppercase tracking-wider text-slate-600 dark:text-slate-400"
                            >
                                Ticket Aktif &amp; Terbaru
                            </h2>
                            <span
                                class="rounded bg-[#0F2A6B]/10 px-1.5 py-0.5 font-mono text-xs tabular-nums text-mnc-navy dark:bg-[#1D4ED8]/25 dark:text-sky-300"
                                x-text="filteredTickets.length"
                            >
                                {{ count($staffTicketsPayload) }}
                            </span>
                        </div>

                        <a
                            href="{{ route('staff.tickets.history') }}"
                            class="text-xs font-medium text-mnc-navy hover:text-mnc-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-sky-300 dark:hover:text-sky-200 dark:focus-visible:ring-sky-400"
                        >
                            Buka History Ticket →
                        </a>
                    </div>

                    <div class="flex flex-col gap-2.5 md:flex-row md:items-center md:justify-between">
                        {{-- Status Filter Tabs --}}
                        <div class="flex flex-wrap items-center gap-1" role="tablist" aria-label="Filter status ticket">
                            @php
                                $statusTabs = [
                                    ['key' => 'all', 'label' => 'Semua'],
                                    ['key' => 'pending', 'label' => 'Menunggu Approval'],
                                    ['key' => 'in_progress', 'label' => 'Sedang Dikerjakan'],
                                    ['key' => 'completed', 'label' => 'Selesai'],
                                ];
                            @endphp
                            @foreach ($statusTabs as $tab)
                                <button
                                    type="button"
                                    role="tab"
                                    x-on:click="setFilter('{{ $tab['key'] }}')"
                                    x-bind:aria-selected="(statusFilter === '{{ $tab['key'] }}').toString()"
                                    x-bind:class="statusFilter === '{{ $tab['key'] }}'
                                        ? 'border-mnc-navy bg-mnc-navy text-white dark:border-mnc-blue dark:bg-mnc-blue dark:text-white'
                                        : 'border-transparent text-slate-600 hover:bg-ws-light-hover hover:text-mnc-navy dark:text-slate-400 dark:hover:bg-ws-hover dark:hover:text-slate-100'"
                                    class="btn-interactive inline-flex min-h-[34px] items-center gap-1.5 rounded-ws-md border px-2.5 py-1 text-xs font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                                >
                                    <span>{{ $tab['label'] }}</span>
                                    <span
                                        class="font-mono text-[11px] tabular-nums opacity-80"
                                        x-text="countByGroup('{{ $tab['key'] }}')"
                                    ></span>
                                </button>
                            @endforeach
                        </div>

                        {{-- Compact Table Search Bar --}}
                        <div class="relative w-full md:w-64">
                            <label for="table-ticket-filter" class="sr-only">Saring daftar ticket</label>
                            <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-2.5 flex items-center text-slate-500 dark:text-slate-400">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                                </svg>
                            </span>
                            <input
                                id="table-ticket-filter"
                                type="search"
                                x-model="searchQuery"
                                x-on:input="$dispatch('staff-ticket-search-sync', searchQuery)"
                                autocomplete="off"
                                placeholder="Filter kode, subjek, kategori..."
                                class="h-9 w-full rounded-ws-md border border-ws-light-border bg-ws-light-canvas pl-8 pr-3 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-1 focus:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                            />
                        </div>
                    </div>
                </div>

                {{-- Empty state: zero tickets created yet --}}
                <div
                    x-show="tickets.length === 0"
                    @if (count($staffTicketsPayload) > 0) x-cloak @endif
                    class="px-6 py-12 text-center"
                >
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Belum ada ticket yang Anda ajukan.
                    </p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        Buat ticket baru untuk mengajukan bantuan ERP, penambahan fitur, atau aplikasi baru.
                    </p>
                    <a
                        href="{{ route('staff.tickets.create') }}"
                        class="btn-interactive mt-4 inline-flex min-h-[38px] items-center justify-center gap-1.5 rounded-ws-md bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                    >
                        <span aria-hidden="true">+</span>
                        <span>Buat Ticket Baru</span>
                    </a>
                </div>

                {{-- Filtered empty state --}}
                <div
                    x-show="tickets.length > 0 && filteredTickets.length === 0"
                    x-cloak
                    class="px-6 py-10 text-center"
                >
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Tidak ada ticket yang sesuai dengan filter saat ini.
                    </p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        Ubah tab status atau bersihkan kata kunci pencarian untuk menampilkan seluruh ticket.
                    </p>
                    <button
                        type="button"
                        x-on:click="resetFilters()"
                        class="btn-interactive mt-4 inline-flex min-h-[38px] items-center justify-center rounded-ws-md border border-ws-light-border bg-white px-3.5 py-1.5 text-xs font-medium text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                    >
                        Reset Filter
                    </button>
                </div>

                {{-- Data Table --}}
                <div
                    x-show="filteredTickets.length > 0"
                    @if (count($staffTicketsPayload) === 0) x-cloak @endif
                    class="overflow-x-auto"
                >
                    <table class="min-w-full border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-b border-ws-light-border bg-ws-light-canvas/90 text-xs font-medium uppercase tracking-wider text-slate-500 dark:border-ws-border dark:bg-ws-canvas/60 dark:text-slate-400">
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5">ID Ticket</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5">Kategori</th>
                                <th scope="col" class="px-4 py-2.5">Subjek</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5">Status</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5">Waktu</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ws-light-border dark:divide-ws-border">
                            <template x-for="ticket in filteredTickets" :key="ticket.id">
                                <tr class="btn-interactive hover:bg-ws-light-hover/70 dark:hover:bg-ws-hover">
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                        <span x-text="'#' + ticket.code"></span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <div class="text-xs font-medium text-slate-700 dark:text-slate-200" x-text="ticket.category"></div>
                                        <div
                                            x-show="ticket.application !== ''"
                                            class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400"
                                            x-text="ticket.application"
                                        ></div>
                                    </td>
                                    <td class="max-w-xs px-4 py-2.5 sm:max-w-md">
                                        <a
                                            x-bind:href="ticket.detail_url"
                                            class="block truncate font-medium text-slate-900 hover:text-mnc-blue hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-slate-100 dark:hover:text-sky-300 dark:focus-visible:ring-sky-400"
                                            x-text="ticket.title"
                                        ></a>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium"
                                            x-bind:class="{
                                                'border-emerald-300 bg-emerald-50 text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300': ticket.tone === 'emerald',
                                                'border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-800 dark:bg-amber-950/60 dark:text-amber-300': ticket.tone === 'amber',
                                                'border-sky-300 bg-sky-50 text-sky-900 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300': ticket.tone === 'sky',
                                                'border-rose-300 bg-rose-50 text-rose-900 dark:border-rose-800 dark:bg-rose-950/60 dark:text-rose-300': ticket.tone === 'rose',
                                            }"
                                        >
                                            <span
                                                aria-hidden="true"
                                                class="h-1.5 w-1.5 shrink-0 rounded-full"
                                                x-bind:class="{
                                                    'bg-emerald-500': ticket.tone === 'emerald',
                                                    'bg-amber-500': ticket.tone === 'amber',
                                                    'bg-sky-500': ticket.tone === 'sky',
                                                    'bg-rose-500': ticket.tone === 'rose',
                                                }"
                                            ></span>
                                            <span x-text="ticket.status_label"></span>
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-500 dark:text-slate-400" x-text="ticket.created_at"></td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right">
                                        <a
                                            x-bind:href="ticket.detail_url"
                                            class="btn-interactive inline-flex min-h-[32px] items-center gap-1 rounded-ws-md px-2.5 py-1 text-xs font-medium text-mnc-navy hover:bg-[#0F2A6B]/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-sky-300 dark:hover:bg-[#1D4ED8]/25 dark:hover:text-sky-200 dark:focus-visible:ring-sky-400"
                                        >
                                            <span>Detail</span>
                                            <span aria-hidden="true">→</span>
                                        </a>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    @elseif ($isHeadOfIt)
        <x-slot name="header">
            <x-page-banner
                :title="'Selamat Datang, '.$currentUser->name.'!'"
                :subtitle="$roleWelcomeNote"
                :badge="$roleLabel"
                :meta="'ID: '.strtoupper($currentUser->username)"
            />
        </x-slot>

        <div class="space-y-8">
            @if (session('status'))
                <div
                    role="status"
                    aria-live="polite"
                    class="rounded-md border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
                >
                    {{ session('status') }}
                </div>
            @endif

            {{-- 1. Ticket Tracker: Kepala staff dapat melihat semua progres tiket yang ada -> Menampilkan detail tugas --}}
            <section aria-labelledby="ithead-ticket-tracker-heading" class="overflow-hidden rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center gap-3.5 border-b border-line pb-4 dark:border-slate-800">
                    <div>
                        <h2 id="ithead-ticket-tracker-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            Ticket Tracker
                        </h2>
                        <p class="mt-0.5 text-sm text-ink-secondary dark:text-slate-300">
                            Kepala Staff IT dapat melihat semua progres ticket yang ada dan membuka detail tugas.
                        </p>
                    </div>
                </div>

                @if (($itHeadTrackedTickets ?? collect())->isEmpty())
                    <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                        <p class="text-sm font-medium text-ink dark:text-slate-100">
                            Belum ada progres ticket yang tercatat.
                        </p>
                    </div>
                @else
                    <div class="mt-5 space-y-3">
                        @foreach ($itHeadTrackedTickets as $ticket)
                            <article class="flex flex-col gap-3 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                                <div class="min-w-0 space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-semibold text-primary dark:text-sky-300">{{ $ticket->ticket_code }}</span>
                                        <span class="rounded-sm border px-2.5 py-0.5 text-xs font-semibold {{ $ticket->workStatusBadgeClass() }}">
                                            {{ $ticket->workStatusLabel() }}
                                        </span>
                                        @if ($ticket->urgencyLabel())
                                            <span class="rounded-sm border border-slate-400/60 bg-white px-2 py-0.5 text-xs font-medium text-ink dark:border-slate-600 dark:bg-slate-900 dark:text-slate-200">
                                                {{ $ticket->urgencyLabel() }}
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="break-words text-sm font-semibold text-ink md:text-base dark:text-white">{{ $ticket->title }}</h3>
                                    <p class="text-xs text-slate-600 dark:text-slate-300">
                                        Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                                        @if ($ticket->estimated_duration)
                                            · Estimasi: {{ $ticket->estimated_duration }}
                                        @endif
                                        · Diperbarui {{ $ticket->updated_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                    </p>
                                    <p class="text-xs text-ink-secondary dark:text-slate-200">
                                        <span class="font-semibold">{{ $ticket->isPendingApproval() || $ticket->isApprovedByItHead() ? 'Status pengajuan:' : 'Status pengerjaan:' }}</span>
                                        {{ $ticket->progress_note ?: $ticket->workStatusLabel() }}
                                    </p>
                                </div>

                                <a
                                    href="{{ route('it-head.monitoring.show', $ticket) }}"
                                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                                >
                                    Detail Tugas
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- 2. History Tugas & 3. Notifikasi --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 lg:gap-8">
                {{-- 2. History Tugas: Menampilkan seluruh history tugas yang pernah dikerjakan -> Detail tugas --}}
                <section aria-labelledby="ithead-history-tugas-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
                    <div class="border-b border-line pb-4 dark:border-slate-800">
                        <h2 id="ithead-history-tugas-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            History Tugas
                        </h2>
                        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                            Menampilkan seluruh history tugas yang pernah dikerjakan.
                        </p>
                    </div>

                    @if (($itHeadHistoryTasks ?? collect())->isEmpty())
                        <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                            <p class="text-sm font-medium text-ink dark:text-slate-100">
                                Belum ada history tugas yang selesai dikerjakan.
                            </p>
                        </div>
                    @else
                        <div class="mt-5 space-y-3">
                            @foreach ($itHeadHistoryTasks as $task)
                                <article class="flex flex-col gap-3 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                                    <div class="min-w-0 space-y-1">
                                        <span class="text-xs font-semibold text-primary dark:text-sky-300">{{ $task->ticket_code }}</span>
                                        <h3 class="break-words text-sm font-semibold text-ink dark:text-white">{{ $task->title }}</h3>
                                        <p class="text-xs text-slate-600 dark:text-slate-300">
                                            Selesai {{ $task->completed_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                                        </p>
                                    </div>

                                    <a
                                        href="{{ route('it-head.monitoring.show', $task) }}"
                                        class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-xs font-semibold text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-700"
                                    >
                                        Detail Tugas
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- 3. Notifikasi: Menampilkan detail notifikasi -> Hapus notifikasi (validasi) --}}
                <section aria-labelledby="ithead-notifikasi-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
                    <div class="border-b border-line pb-4 dark:border-slate-800">
                        <h2 id="ithead-notifikasi-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            Notifikasi
                        </h2>
                        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                            Menampilkan detail notifikasi beserta opsi hapus notifikasi.
                        </p>
                    </div>

                    @if (($itHeadNotifications ?? collect())->isEmpty())
                        <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                            <p class="text-sm font-medium text-ink dark:text-slate-100">
                                Belum ada notifikasi yang tersedia.
                            </p>
                        </div>
                    @else
                        <div class="mt-5 space-y-3">
                            @foreach ($itHeadNotifications as $notification)
                                <article class="space-y-3 rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                                    <div class="space-y-1">
                                        <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                            {{ $notification->ticket?->ticket_code ?? 'Notifikasi Sistem' }}
                                        </span>
                                        <p class="break-words text-sm text-ink dark:text-white">{{ $notification->message }}</p>
                                        <p class="text-xs text-slate-600 dark:text-slate-300">
                                            Pengirim: {{ $notification->sender?->name ?? 'Administrator' }} · {{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <a
                                            href="{{ route('it-head.notifications.show', $notification) }}"
                                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-3.5 py-2 text-xs font-semibold text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-700"
                                        >
                                            Detail Notifikasi
                                        </a>

                                        <button
                                            type="button"
                                            x-data=""
                                            x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-dash-notif-{{ $notification->id }}')"
                                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                        >
                                            Hapus Notifikasi
                                        </button>

                                        <x-modal name="confirm-delete-dash-notif-{{ $notification->id }}" focusable>
                                            <form method="POST" action="{{ route('it-head.notifications.destroy', $notification) }}" class="p-6 dark:bg-slate-900">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="redirect_to" value="dashboard">

                                                <h2 class="text-lg font-semibold text-ink dark:text-white">
                                                    Konfirmasi Hapus Notifikasi
                                                </h2>

                                                <p class="mt-2 text-sm text-ink-secondary dark:text-slate-300">
                                                    Apakah Anda yakin ingin menghapus notifikasi ini?
                                                </p>

                                                <div class="mt-6 flex flex-wrap justify-end gap-3">
                                                    <button
                                                        type="button"
                                                        x-on:click="$dispatch('close')"
                                                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                                                    >
                                                        Tidak
                                                    </button>

                                                    <button
                                                        type="submit"
                                                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                                    >
                                                        Ya, Hapus
                                                    </button>
                                                </div>
                                            </form>
                                        </x-modal>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        </div>
    @else
    {{-- Section 6: Welcoming & Larger Page Header per user request & spesifikasi-desain-ui.md --}}
    <x-slot name="header">
        <div class="rounded-md border border-line bg-white p-6 md:p-8 lg:p-10 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-6 border-b-2 border-primary pb-6 lg:flex-row lg:items-center lg:justify-between lg:pb-8 dark:border-sky-400">
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center rounded-sm bg-primary px-3 py-1 text-xs font-semibold text-white md:text-sm dark:bg-sky-400 dark:text-slate-950">
                            {{ $roleLabel }}
                        </span>
                        <span class="inline-flex items-center rounded-sm border border-slate-300 bg-subtle px-3 py-1 text-xs font-medium text-ink-secondary md:text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            ID: {{ strtoupper($currentUser->username ?? 'USER') }} · {{ $currentUser->email }}
                        </span>
                    </div>

                    <h1 class="text-2xl font-semibold tracking-tight text-primary sm:text-3xl md:text-4xl lg:text-[42px] lg:leading-[1.15] dark:text-white">
                        Selamat Datang, {{ $currentUser->name }}!
                    </h1>

                    <p class="max-w-3xl text-sm leading-relaxed text-ink-secondary md:text-base lg:text-lg dark:text-slate-300">
                        {{ $roleWelcomeNote }}
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-3.5 self-start rounded-md border border-line bg-subtle px-5 py-4 lg:self-center dark:border-slate-700 dark:bg-slate-800/80">
                    <div>
                        <p class="text-xs font-medium text-ink-muted md:text-[13px] dark:text-slate-400">
                            Periode Akademik Aktif
                        </p>
                        <p class="text-xl font-semibold leading-tight text-ink lg:text-2xl dark:text-white">
                            2026/2027
                        </p>
                        <p class="text-sm font-medium text-primary lg:text-base dark:text-sky-300">
                            Semester Ganjil
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-ink-muted md:text-sm dark:text-slate-300">
                <p>
                    Modul aktif: <span class="font-semibold text-primary dark:text-sky-300" x-text="activeFeatureLabel">Dashboard Utama</span>
                </p>
                <p>
                    Status sesi: Terautentikasi di Portal ERP Internal MNC University
                </p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8 lg:space-y-10">
        {{-- Active Dummy Feature Panel when user selects a sidebar feature other than Dashboard --}}
        <section
            x-show="activeMenu !== 'dashboard'"
            x-cloak
            aria-live="polite"
            class="rounded-md border border-primary/30 bg-white p-5 md:p-7 dark:border-sky-400/40 dark:bg-slate-900"
        >
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center rounded-sm border border-sky-200 bg-[#F0F9FF] px-2.5 py-1 text-xs font-medium text-[#0369A1] dark:border-sky-800 dark:bg-sky-950 dark:text-sky-200">
                        Modul Dummy (Segera Hadir)
                    </span>
                    <h2 class="mt-2 text-lg font-medium text-ink lg:text-xl dark:text-white" x-text="'Pratinjau Modul: ' + activeFeatureLabel">
                        Pratinjau Modul
                    </h2>
                    <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                        Halaman fitur <span class="font-medium text-primary dark:text-sky-300" x-text="activeFeatureLabel"></span> sedang disiapkan untuk akun <span class="font-medium">{{ $currentUser->username }}</span>. Pilih kembali Dashboard untuk melihat ringkasan utama.
                    </p>
                </div>

                <button
                    type="button"
                    x-on:click="selectFeature('dashboard', 'Dashboard Utama')"
                    class="btn-interactive inline-flex h-11 shrink-0 items-center justify-center rounded-md bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                >
                    Kembali ke Dashboard
                </button>
            </div>
        </section>

        {{-- Statistik semester: data akademik belum terhubung, jadi angka tidak ditampilkan --}}
        <section aria-label="Ringkasan Statistik Semester Ini" class="grid grid-cols-1 gap-px overflow-hidden rounded-md border border-line bg-line sm:grid-cols-2 xl:grid-cols-4 dark:border-slate-800 dark:bg-slate-800">
            <x-stat-tile label="Mata Kuliah Diampu" value="Belum tersedia" caption="Data semester belum terhubung" action="Lihat jadwal" x-on:click="selectFeature('jadwal', 'Jadwal Perkuliahan')" />
            <x-stat-tile label="Mahasiswa Diajar" value="Belum tersedia" caption="Data semester belum terhubung" action="Lihat data mahasiswa" x-on:click="selectFeature('data-mahasiswa', 'Data Mahasiswa')" />
            <x-stat-tile label="SKS Diampu" value="Belum tersedia" caption="Data semester belum terhubung" action="Review KRS" x-on:click="selectFeature('review-krs', 'Review & Approve KRS')" />
            <x-stat-tile label="Materi Diunggah" value="Belum tersedia" caption="Data semester belum terhubung" action="Kelola materi" x-on:click="selectFeature('kelola-materi', 'Kelola Materi & Presensi')" />
        </section>

        {{-- Section 8: Jadwal Kuliah Hari Ini per spesifikasi-desain-ui.md --}}
        <section aria-labelledby="jadwal-heading" class="rounded-md border border-line bg-white p-5 lg:p-[30px] dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 id="jadwal-heading" class="text-base font-medium text-ink lg:text-xl dark:text-white">
                        Jadwal Kuliah Hari Ini
                    </h2>
                    <p class="mt-1 text-[13px] text-ink-secondary lg:text-base dark:text-slate-300">
                        Ringkasan jadwal perkuliahan untuk hari ini.
                    </p>

                    {{-- Interactive UI state switcher to preview Empty / Sample Dummy / Loading / Error states (section 12.1) --}}
                    <div class="mt-3 flex flex-wrap gap-2" role="group" aria-label="Simulasi status jadwal">
                        <button
                            type="button"
                            x-on:click="scheduleState = 'empty'"
                            x-bind:aria-pressed="(scheduleState === 'empty').toString()"
                            x-bind:class="scheduleState === 'empty' ? 'bg-primary text-white dark:bg-sky-400 dark:text-slate-950' : 'bg-subtle text-ink-secondary hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200'"
                            class="btn-interactive min-h-[44px] rounded-sm border border-slate-400 px-3 text-xs font-medium dark:border-slate-600"
                        >
                            State Kosong
                        </button>
                        <button
                            type="button"
                            x-on:click="scheduleState = 'populated'"
                            x-bind:aria-pressed="(scheduleState === 'populated').toString()"
                            x-bind:class="scheduleState === 'populated' ? 'bg-primary text-white dark:bg-sky-400 dark:text-slate-950' : 'bg-subtle text-ink-secondary hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200'"
                            class="btn-interactive min-h-[44px] rounded-sm border border-slate-400 px-3 text-xs font-medium dark:border-slate-600"
                        >
                            Contoh Data Dummy
                        </button>
                        <button
                            type="button"
                            x-on:click="scheduleState = 'loading'"
                            x-bind:aria-pressed="(scheduleState === 'loading').toString()"
                            x-bind:class="scheduleState === 'loading' ? 'bg-primary text-white dark:bg-sky-400 dark:text-slate-950' : 'bg-subtle text-ink-secondary hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200'"
                            class="btn-interactive min-h-[44px] rounded-sm border border-slate-400 px-3 text-xs font-medium dark:border-slate-600"
                        >
                            State Loading
                        </button>
                        <button
                            type="button"
                            x-on:click="scheduleState = 'error'"
                            x-bind:aria-pressed="(scheduleState === 'error').toString()"
                            x-bind:class="scheduleState === 'error' ? 'bg-primary text-white dark:bg-sky-400 dark:text-slate-950' : 'bg-subtle text-ink-secondary hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200'"
                            class="btn-interactive min-h-[44px] rounded-sm border border-slate-400 px-3 text-xs font-medium dark:border-slate-600"
                        >
                            State Error
                        </button>
                    </div>
                </div>

                {{-- Badge "Total" per section 2.1 & 8 --}}
                <div class="flex h-16 min-w-[68px] flex-col items-center justify-center self-start rounded-sm border border-[#E0F2FE] bg-[#F0F9FF] px-3 text-[#0369A1] dark:border-sky-800 dark:bg-sky-950 dark:text-sky-200">
                    <span class="text-[11px] font-normal lg:text-[13px]">Total</span>
                    <span class="text-lg font-semibold leading-tight lg:text-2xl" x-text="scheduleState === 'populated' ? '1' : '0'">0</span>
                </div>
            </div>

            {{-- Empty state (default per screenshot & section 8) --}}
            <div
                x-show="scheduleState === 'empty'"
                class="mt-5 rounded-sm border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60"
            >
                <p class="text-sm font-normal text-ink lg:text-base dark:text-slate-100">
                    Tidak ada jadwal kuliah untuk hari ini.
                </p>
                <p class="mt-1 text-xs text-ink-muted lg:text-[13px] dark:text-slate-300">
                    Nikmati waktunya, cek lagi besok ya.
                </p>
            </div>

            {{-- Populated state with explicitly labeled dummy preview item per section 8.1 --}}
            <div
                x-show="scheduleState === 'populated'"
                x-cloak
                class="mt-5 rounded-sm border border-line bg-white p-4 dark:border-slate-700 dark:bg-slate-800"
            >
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="inline-block rounded-sm bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-900 dark:bg-amber-950 dark:text-amber-200">
                            [DATA DUMMY CONTOH]
                        </span>
                        <p class="mt-1 text-sm font-medium text-ink lg:text-base dark:text-white">
                            08:00 - 10:30 · Pemrograman Web Lanjut
                        </p>
                        <p class="text-xs text-ink-muted lg:text-[13px] dark:text-slate-300">
                            Kelas A · Ruang 3.04 · 3 SKS
                        </p>
                    </div>
                    <button
                        type="button"
                        x-on:click="selectFeature('kelola-materi', 'Kelola Materi & Presensi')"
                        class="btn-interactive inline-flex h-11 items-center justify-center rounded-md bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover dark:bg-sky-400 dark:text-slate-950"
                    >
                        Masuk Kelas
                    </button>
                </div>
            </div>

            {{-- Loading state per section 12.1 --}}
            <div
                x-show="scheduleState === 'loading'"
                x-cloak
                role="status"
                aria-live="polite"
                class="mt-5 rounded-sm border border-line bg-subtle p-6 dark:border-slate-700 dark:bg-slate-800/60"
            >
                <div class="mx-auto max-w-md space-y-3 text-center">
                    <div class="mx-auto h-4 w-3/4 animate-pulse rounded-sm bg-slate-300 motion-reduce:animate-none dark:bg-slate-700"></div>
                    <div class="mx-auto h-3 w-1/2 animate-pulse rounded-sm bg-slate-300 motion-reduce:animate-none dark:bg-slate-700"></div>
                    <p class="text-xs text-ink-secondary dark:text-slate-300">Memuat jadwal perkuliahan hari ini...</p>
                </div>
            </div>

            {{-- Error state per section 12.1 --}}
            <div
                x-show="scheduleState === 'error'"
                x-cloak
                role="alert"
                class="mt-5 rounded-sm border border-rose-300 bg-rose-50 p-6 text-center dark:border-rose-800 dark:bg-rose-950/50"
            >
                <p class="text-sm font-medium text-rose-900 dark:text-rose-200">
                    Gagal memuat jadwal perkuliahan hari ini.
                </p>
                <p class="mt-1 text-xs text-rose-800 dark:text-rose-300">
                    Periksa koneksi jaringan internal atau muat ulang jadwal.
                </p>
                <button
                    type="button"
                    x-on:click="scheduleState = 'empty'"
                    class="btn-interactive mt-3 inline-flex h-11 items-center justify-center rounded-md bg-rose-800 px-4 text-xs font-semibold text-white hover:bg-rose-900 dark:bg-rose-400 dark:text-slate-950"
                >
                    Coba lagi
                </button>
            </div>

            <div class="mt-5 h-1 w-full rounded-full bg-[#EEF2F7] dark:bg-slate-800"></div>
        </section>

        {{-- Presensi & kegiatan: modul akademik belum mengirim data, jadi tidak ada persentase yang ditampilkan --}}
        <section aria-labelledby="perkuliahan-heading" class="rounded-md border border-line bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-line p-5 lg:px-7 dark:border-slate-800">
                <h2 id="perkuliahan-heading" class="text-base font-semibold text-ink lg:text-lg dark:text-white">Presensi &amp; kegiatan perkuliahan</h2>
                <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">Persentase kehadiran dan realisasi pertemuan akan muncul setelah modul akademik terhubung.</p>
            </div>
            <dl class="grid grid-cols-1 gap-px bg-line sm:grid-cols-2 dark:bg-slate-800">
                <div class="bg-white p-5 lg:px-7 dark:bg-slate-900">
                    <dt class="text-sm font-medium text-ink-secondary dark:text-slate-300">Kehadiran mahasiswa</dt>
                    <dd class="mt-1 text-sm text-ink dark:text-slate-100">Belum ada mahasiswa yang melakukan presensi.</dd>
                    <dd class="mt-4">
                        <button type="button" x-on:click="selectFeature('kelola-materi', 'Kelola Materi & Presensi')" class="inline-flex min-h-[44px] items-center rounded-md border border-slate-500 bg-white px-4 text-sm font-semibold text-ink transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800">Rekap presensi</button>
                    </dd>
                </div>
                <div class="bg-white p-5 lg:px-7 dark:bg-slate-900">
                    <dt class="text-sm font-medium text-ink-secondary dark:text-slate-300">Pertemuan terlaksana</dt>
                    <dd class="mt-1 text-sm text-ink dark:text-slate-100">Belum ada kegiatan perkuliahan tercatat.</dd>
                    <dd class="mt-4">
                        <button type="button" x-on:click="selectFeature('input-rps', 'Input RPS')" class="inline-flex min-h-[44px] items-center rounded-md border border-slate-500 bg-white px-4 text-sm font-semibold text-ink transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800">Buka Input RPS</button>
                    </dd>
                </div>
            </dl>
        </section>

        <nav aria-label="Pintasan cepat" class="flex flex-wrap gap-3">
            <button type="button" x-on:click="selectFeature('input-nilai', 'Input Nilai')" class="inline-flex min-h-[44px] items-center rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300">Input nilai</button>
            <button type="button" x-on:click="selectFeature('kelola-materi', 'Kelola Materi & Presensi')" class="inline-flex min-h-[44px] items-center rounded-md border border-slate-500 bg-white px-4 text-sm font-semibold text-ink transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800">Kelola materi</button>
            <button type="button" x-on:click="selectFeature('laporan-bkd', 'Generate Laporan BKD')" class="inline-flex min-h-[44px] items-center rounded-md border border-slate-500 bg-white px-4 text-sm font-semibold text-ink transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800">Laporan BKD</button>
        </nav>
    </div>
    @endif
</x-app-layout>
