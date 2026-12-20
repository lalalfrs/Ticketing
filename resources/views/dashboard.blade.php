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
        @php
            $adminTicketsList = ($recentTickets ?? collect());
            $adminTicketMeta = $adminTicketsList->map(function (\App\Models\Ticket $ticket): array {
                $stage = $ticket->workflowStage();

                return [
                    'id' => (int) $ticket->id,
                    'filter_group' => $stage['filterGroup'],
                    'search' => mb_strtolower(trim($ticket->ticket_code.' '.$ticket->title.' '.($ticket->user?->name ?? '').' '.($ticket->resolvedApplicationName() ?? '').' '.$ticket->workStatusLabel())),
                ];
            })->values()->all();

            $adminBars = [
                ['label' => 'Menunggu', 'count' => (int) ($adminStats['pending_tickets'] ?? 0), 'highlight' => false, 'href' => route('admin.tickets.tracking', ['status' => 'pending'])],
                ['label' => 'Proses', 'count' => (int) ($adminStats['in_progress_tickets'] ?? 0), 'highlight' => true, 'href' => route('admin.tickets.tracking', ['status' => 'in_progress'])],
                ['label' => 'Selesai', 'count' => (int) ($adminStats['completed_tickets'] ?? 0), 'highlight' => false, 'href' => route('admin.tickets.history', ['status' => 'completed'])],
                ['label' => 'Ditolak', 'count' => (int) ($adminStats['rejected_tickets'] ?? 0), 'highlight' => false, 'href' => route('admin.tickets.history', ['status' => 'rejected'])],
            ];
        @endphp

        <div
            x-data="{
                items: @js($adminTicketMeta),
                statusFilter: 'all',
                searchQuery: '',
                matches(id) {
                    const item = this.items.find((row) => row.id === id);
                    if (!item) return false;
                    const matchesStatus = this.statusFilter === 'all' || item.filter_group === this.statusFilter;
                    if (!matchesStatus) return false;
                    const q = this.searchQuery.trim().toLowerCase();
                    return !q || item.search.includes(q);
                },
                get visibleCount() {
                    const q = this.searchQuery.trim().toLowerCase();
                    return this.items.filter((item) => {
                        const matchesStatus = this.statusFilter === 'all' || item.filter_group === this.statusFilter;
                        return matchesStatus && (!q || item.search.includes(q));
                    }).length;
                },
                resetFilters() {
                    this.statusFilter = 'all';
                    this.searchQuery = '';
                }
            }"
            class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12"
        >
            {{-- Left Column: Overview + Chart + 2x2 KPIs + Recent Feeds --}}
            <div class="min-w-0 space-y-5 xl:col-span-5">
                <section aria-label="Ringkasan Fitur Ticketing Admin" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-lg font-semibold text-mnc-navy dark:text-slate-100">
                                    Selamat Datang, {{ $currentUser->name }}!
                                </h1>
                                <span class="inline-flex items-center rounded-ws-md border border-ws-light-border bg-ws-light-canvas px-2 py-0.5 text-xs font-medium text-mnc-navy dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300">
                                    {{ $roleLabel }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                Pantau progres ticket, aktivitas akun, dan notifikasi sistem.
                            </p>
                        </div>

                        <a
                            href="{{ route('admin.tickets.tracking') }}"
                            class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl bg-amber-500 px-3.5 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                        >
                            Kelola Ticket Tracking
                        </a>
                    </div>

                    <x-status-bar-chart title="Distribusi Status Ticket" :bars="$adminBars" />

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <a
                            href="{{ route('admin.tickets.tracking', ['status' => 'in_progress']) }}"
                            class="btn-interactive rounded-xl bg-mnc-navy p-4 text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-mnc-blue dark:hover:bg-blue-600 dark:focus-visible:ring-sky-400"
                        >
                            <p class="font-mono text-2xl font-semibold tabular-nums">
                                {{ $adminStats['in_progress_tickets'] ?? 0 }}
                            </p>
                            <p class="mt-1 text-xs font-semibold text-white">
                                Ticket In Progress
                            </p>
                            <p class="mt-0.5 text-[11px] text-sky-200 dark:text-blue-100">
                                Masih dalam pengerjaan →
                            </p>
                        </a>

                        <a
                            href="{{ route('admin.tickets.history', ['status' => 'completed']) }}"
                            class="btn-interactive rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 transition-colors hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <p class="font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                {{ $adminStats['completed_tickets'] ?? 0 }}
                            </p>
                            <p class="mt-1 text-xs font-semibold text-slate-900 dark:text-slate-100">
                                Ticket Selesai
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                Lihat di history ticket →
                            </p>
                        </a>

                        <a
                            href="{{ route('admin.notifications.index') }}"
                            class="btn-interactive rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 transition-colors hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <p class="font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                {{ $adminStats['total_notifications'] ?? 0 }}
                            </p>
                            <p class="mt-1 text-xs font-semibold text-slate-900 dark:text-slate-100">
                                Total Notifikasi
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                Kelola notifikasi →
                            </p>
                        </a>

                        <a
                            href="{{ route('admin.users.index') }}"
                            class="btn-interactive rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 transition-colors hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <p class="font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                {{ $adminStats['total_users'] ?? 0 }}
                            </p>
                            <p class="mt-1 text-xs font-semibold text-slate-900 dark:text-slate-100">
                                Total Pengguna
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                Kelola akun aktif →
                            </p>
                        </a>
                    </div>
                </section>

                {{-- Aktivitas Pengguna Terbaru --}}
                <section aria-labelledby="admin-logs-heading" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
                    <div class="flex items-center justify-between gap-3 border-b border-ws-light-border pb-3.5 dark:border-ws-border">
                        <h2 id="admin-logs-heading" class="text-sm font-semibold text-mnc-navy dark:text-slate-100">
                            Aktivitas Pengguna Terbaru
                        </h2>
                        <a
                            href="{{ route('admin.activity-logs.index') }}"
                            class="text-xs font-medium text-mnc-navy hover:text-mnc-blue hover:underline dark:text-sky-300"
                        >
                            Lihat Semua
                        </a>
                    </div>

                    @if (($recentLogs ?? collect())->isEmpty())
                        <p class="mt-4 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 text-center text-xs text-slate-600 dark:border-ws-border dark:bg-ws-canvas/60 dark:text-slate-400">
                            Belum ada catatan aktivitas pengguna.
                        </p>
                    @else
                        <ul class="mt-2 divide-y divide-ws-light-border dark:divide-ws-border">
                            @foreach ($recentLogs as $log)
                                <li class="flex items-start justify-between gap-3 py-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <p class="truncate text-sm font-medium text-slate-900 dark:text-slate-100">
                                                {{ $log->user?->name ?? 'Pengguna Terhapus' }}
                                            </p>
                                            <span class="rounded-full border border-ws-light-border bg-ws-light-canvas px-2 py-0.5 text-[10px] font-semibold uppercase text-mnc-navy dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300">
                                                {{ $log->user?->roleBadgeLabel() ?? 'USER' }}
                                            </span>
                                        </div>
                                        <p class="mt-0.5 truncate text-xs text-slate-700 dark:text-slate-300">
                                            {{ $log->resolvedDescription() }}
                                        </p>
                                        <p class="mt-0.5 truncate font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                            {{ $log->resolvedPath() }} · {{ $log->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                        </p>
                                    </div>
                                    <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $log->actionBadgeClass() }}">
                                        {{ $log->actionLabel() }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                {{-- Notifikasi Terbaru --}}
                <section aria-labelledby="admin-notif-heading" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
                    <div class="flex items-center justify-between gap-3 border-b border-ws-light-border pb-3.5 dark:border-ws-border">
                        <h2 id="admin-notif-heading" class="text-sm font-semibold text-mnc-navy dark:text-slate-100">
                            Notifikasi Terbaru
                        </h2>
                        <a
                            href="{{ route('admin.notifications.index') }}"
                            class="text-xs font-medium text-mnc-navy hover:text-mnc-blue hover:underline dark:text-sky-300"
                        >
                            Kelola Notifikasi
                        </a>
                    </div>

                    @if (($recentNotifications ?? collect())->isEmpty())
                        <p class="mt-4 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 text-center text-xs text-slate-600 dark:border-ws-border dark:bg-ws-canvas/60 dark:text-slate-400">
                            Belum ada notifikasi yang dikirimkan.
                        </p>
                    @else
                        <ul class="mt-2 divide-y divide-ws-light-border dark:divide-ws-border">
                            @foreach ($recentNotifications as $notification)
                                @php
                                    $isUnread = in_array((int) $notification->id, $unreadNotificationIds ?? [], true);
                                @endphp
                                <li class="py-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-mono text-xs font-semibold text-mnc-navy dark:text-sky-300">
                                                {{ $notification->ticket?->ticket_code ?? 'Projek Terhapus' }}
                                            </span>
                                            @if ($isUnread)
                                                <span class="inline-flex items-center rounded-full bg-rose-700 px-2 py-0.5 text-[10px] font-semibold text-white dark:bg-rose-500 dark:text-slate-950">
                                                    Baru
                                                </span>
                                            @endif
                                        </div>
                                        <span class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                            {{ $notification->sent_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                        </span>
                                    </div>
                                    <p class="mt-1 line-clamp-2 text-xs text-slate-700 dark:text-slate-200">
                                        {{ $notification->message }}
                                    </p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            {{-- Right Column: Contrasting Framed Workspace Panel + Quick Access --}}
            <div class="min-w-0 space-y-5 xl:col-span-7">
                <section
                    aria-labelledby="progres-terbaru-heading"
                    class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
                >
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-2.5">
                            <h2 id="progres-terbaru-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                                Progres Ticket Terbaru
                            </h2>
                            <span
                                class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300"
                                x-text="visibleCount"
                            >
                                {{ $adminTicketsList->count() }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-1 rounded-xl bg-ws-surface p-1 dark:bg-ws-canvas" role="tablist" aria-label="Filter status progres ticket">
                            @foreach ([
                                ['key' => 'all', 'label' => 'Semua'],
                                ['key' => 'pending', 'label' => 'Menunggu'],
                                ['key' => 'in_progress', 'label' => 'Proses'],
                                ['key' => 'completed', 'label' => 'Selesai'],
                            ] as $tab)
                                <button
                                    type="button"
                                    role="tab"
                                    x-on:click="statusFilter = '{{ $tab['key'] }}'"
                                    x-bind:aria-selected="(statusFilter === '{{ $tab['key'] }}').toString()"
                                    x-bind:class="statusFilter === '{{ $tab['key'] }}'
                                        ? 'bg-amber-400 text-slate-950 font-semibold'
                                        : 'text-slate-300 hover:text-white'"
                                    class="btn-interactive min-h-[34px] rounded-lg px-3 py-1 text-xs focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                                >
                                    {{ $tab['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="admin-ticket-filter" class="sr-only">Saring progres ticket terbaru</label>
                        <div class="relative">
                            <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500 dark:text-slate-400">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                                </svg>
                            </span>
                            <input
                                id="admin-ticket-filter"
                                type="search"
                                x-model="searchQuery"
                                autocomplete="off"
                                placeholder="Cari kode ticket, judul, pemohon, atau aplikasi..."
                                class="h-10 w-full rounded-xl border border-[#C9DAF5] bg-white pl-9 pr-3 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:outline-none focus:ring-1 focus:ring-mnc-blue dark:border-[#243B64] dark:bg-[#0B1325] dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                            />
                        </div>
                    </div>

                    @if ($adminTicketsList->isEmpty())
                        <div class="mt-5 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                            <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                                Belum ada ticket yang tercatat saat ini.
                            </p>
                        </div>
                    @else
                        <div
                            x-show="visibleCount === 0"
                            x-cloak
                            class="mt-5 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]"
                        >
                            <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                                Tidak ada ticket yang sesuai dengan filter saat ini.
                            </p>
                            <button
                                type="button"
                                x-on:click="resetFilters()"
                                class="btn-interactive mt-3 inline-flex min-h-[38px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-surface dark:text-sky-300"
                            >
                                Reset Filter
                            </button>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-3.5 md:grid-cols-2">
                            @foreach ($adminTicketsList as $ticket)
                                @php
                                    $stage = $ticket->workflowStage();
                                @endphp
                                <article
                                    x-show="matches({{ (int) $ticket->id }})"
                                    class="flex flex-col justify-between gap-3 rounded-xl border border-[#D6E2F5] bg-white p-4 transition-colors hover:border-mnc-blue dark:border-[#22365A] dark:bg-[#0B1325] dark:hover:border-sky-400"
                                >
                                    <div class="space-y-2.5">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                                {{ $ticket->ticket_code }}
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $ticket->workStatusBadgeClass() }}">
                                                <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full {{ $stage['dotClass'] }}"></span>
                                                <span>{{ $ticket->isCompleted() ? 'Selesai' : ($ticket->isInProgress() ? 'In Progress' : $ticket->workStatusLabel()) }}</span>
                                            </span>
                                        </div>

                                        <div>
                                            <h3 class="line-clamp-2 text-sm font-semibold text-slate-900 dark:text-slate-100">
                                                {{ $ticket->title }}
                                            </h3>
                                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                                {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                                                @if ($ticket->resolvedApplicationName())
                                                    · {{ $ticket->resolvedApplicationName() }}
                                                @endif
                                            </p>
                                            @if ($ticket->progress_note)
                                                <p class="mt-1.5 line-clamp-2 text-xs text-slate-600 dark:text-slate-300">
                                                    {{ $ticket->progress_note }}
                                                </p>
                                            @endif
                                        </div>

                                        <div>
                                            <div class="mb-1 flex items-center justify-between text-[11px]">
                                                <span class="font-medium text-slate-600 dark:text-slate-400">{{ $stage['step'] }}</span>
                                                <span class="font-mono tabular-nums text-slate-600 dark:text-slate-400">{{ $stage['percent'] }}%</span>
                                            </div>
                                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                                                <div class="h-full rounded-full {{ $stage['barClass'] }}" style="width: {{ $stage['percent'] }}%;"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between gap-2 border-t border-ws-light-border pt-3 dark:border-ws-border">
                                        <span class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                            {{ $ticket->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                        </span>
                                        <a
                                            href="{{ $ticket->isCompleted() ? route('admin.tickets.show', $ticket) : route('admin.tickets.tracking') }}"
                                            class="btn-interactive inline-flex min-h-[34px] items-center gap-1 rounded-lg bg-mnc-navy/10 px-3 py-1 text-xs font-semibold text-mnc-navy hover:bg-mnc-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400/15 dark:text-sky-300 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                                        >
                                            <span>{{ $ticket->isCompleted() ? 'Lihat Detail' : ($ticket->isInProgress() ? 'Update Progress' : 'Lihat Status') }}</span>
                                            <span aria-hidden="true">→</span>
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- Akses Cepat Fitur Admin --}}
                <section aria-label="Akses Cepat Fitur Admin" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
                    <h2 class="text-xs font-medium uppercase tracking-wider text-slate-600 dark:text-slate-400">
                        Akses Cepat Fitur Admin
                    </h2>
                    <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <a href="{{ route('admin.tickets.tracking') }}" class="btn-interactive flex min-h-[68px] flex-col justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-3.5 hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover">
                            <span class="text-sm font-semibold text-mnc-navy dark:text-sky-300">Ticket Tracking</span>
                            <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Pantau &amp; perbarui progres</span>
                        </a>
                        <a href="{{ route('admin.activity-logs.index') }}" class="btn-interactive flex min-h-[68px] flex-col justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-3.5 hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover">
                            <span class="text-sm font-semibold text-mnc-navy dark:text-sky-300">Activity Logs</span>
                            <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Pantau aktivitas semua role &amp; route</span>
                        </a>
                        <a href="{{ route('admin.tickets.history') }}" class="btn-interactive flex min-h-[68px] flex-col justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-3.5 hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover">
                            <span class="text-sm font-semibold text-mnc-navy dark:text-sky-300">History Ticket</span>
                            <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Lihat seluruh riwayat ticket</span>
                        </a>
                        <a href="{{ route('admin.notifications.index') }}" class="btn-interactive flex min-h-[68px] flex-col justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-3.5 hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover">
                            <span class="text-sm font-semibold text-mnc-navy dark:text-sky-300">Manajemen Notifikasi</span>
                            <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Push &amp; hapus notifikasi</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="btn-interactive flex min-h-[68px] flex-col justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-3.5 hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover">
                            <span class="text-sm font-semibold text-mnc-navy dark:text-sky-300">Manajemen Pengguna</span>
                            <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Tambah &amp; hapus akun</span>
                        </a>
                        <a href="{{ route('applications.index') }}" class="btn-interactive flex min-h-[68px] flex-col justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-3.5 hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover">
                            <span class="text-sm font-semibold text-mnc-navy dark:text-sky-300">Manajemen Aplikasi</span>
                            <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Kelola daftar aplikasi ticket</span>
                        </a>
                    </div>
                </section>
            </div>
        </div>
    @elseif ($isStaff)
        @php
            $staffTicketsList = ($staffTickets ?? collect());
            $staffTicketMeta = $staffTicketsList
                ->map(function (\App\Models\Ticket $ticket): array {
                    $stage = $ticket->workflowStage();

                    return [
                        'id' => (int) $ticket->id,
                        'filter_group' => $stage['filterGroup'],
                        'search' => mb_strtolower(trim($ticket->ticket_code.' '.$ticket->title.' '.($ticket->service_category ?? '').' '.($ticket->resolvedApplicationName() ?? '').' '.$ticket->workStatusLabel())),
                    ];
                })
                ->values()
                ->all();

            $staffBars = [
                ['label' => 'Menunggu', 'count' => (int) ($staffStats['pending_approval'] ?? 0), 'highlight' => false, 'href' => route('staff.tickets.history', ['status' => 'pending'])],
                ['label' => 'Proses', 'count' => (int) ($staffStats['in_progress'] ?? 0), 'highlight' => true, 'href' => route('staff.tickets.history', ['status' => 'in_progress'])],
                ['label' => 'Selesai', 'count' => (int) ($staffStats['completed'] ?? 0), 'highlight' => false, 'href' => route('staff.tickets.history', ['status' => 'completed'])],
                ['label' => 'Ditolak', 'count' => (int) ($staffStats['rejected'] ?? 0), 'highlight' => false, 'href' => route('staff.tickets.history', ['status' => 'rejected'])],
            ];
        @endphp

        <div
            x-data="{
                items: @js($staffTicketMeta),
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
                },
                matches(id) {
                    const item = this.items.find((row) => row.id === id);
                    if (!item) return false;
                    const matchesStatus = this.statusFilter === 'all' || item.filter_group === this.statusFilter;
                    if (!matchesStatus) return false;
                    const keyword = this.searchQuery.trim().toLowerCase();
                    return !keyword || item.search.includes(keyword);
                },
                get visibleCount() {
                    const keyword = this.searchQuery.trim().toLowerCase();
                    return this.items.filter((item) => {
                        const matchesStatus = this.statusFilter === 'all' || item.filter_group === this.statusFilter;
                        return matchesStatus && (!keyword || item.search.includes(keyword));
                    }).length;
                },
                countByGroup(group) {
                    if (group === 'all') {
                        return this.items.length;
                    }
                    return this.items.filter((item) => item.filter_group === group).length;
                },
            }"
            class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12"
        >
            {{-- Left Column: Ringkasan Ticket + Bar Chart + 2x2 KPI Grid + Notifikasi Terbaru --}}
            <div class="min-w-0 space-y-5 xl:col-span-5">
                <section aria-label="Ringkasan Metrik Ticket" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-lg font-semibold text-mnc-navy dark:text-slate-100">
                                    Dashboard
                                </h1>
                                <span class="inline-flex items-center rounded-ws-md border border-ws-light-border bg-ws-light-canvas px-2.5 py-0.5 text-xs font-medium text-mnc-navy dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300">
                                    {{ $roleLabel }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                Ringkasan status pengajuan ticket pribadi Anda.
                            </p>
                        </div>

                        <a
                            href="{{ route('staff.tickets.create') }}"
                            class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center gap-1.5 rounded-xl bg-amber-500 px-3.5 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-ws-surface"
                        >
                            <span aria-hidden="true">+</span>
                            <span>Buat Ticket Baru</span>
                        </a>
                    </div>

                    <x-status-bar-chart title="Distribusi Status Ticket" :bars="$staffBars" />

                    {{-- 2x2 Action KPI Tiles linking directly to matching Staff Tracker / Notifications --}}
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <a
                            href="{{ route('staff.tickets.history', ['status' => 'pending']) }}"
                            class="btn-interactive block rounded-xl bg-mnc-navy p-4 text-left text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-mnc-blue dark:hover:bg-blue-600 dark:focus-visible:ring-sky-400"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-2xl font-semibold tabular-nums">
                                    {{ $staffStats['pending_approval'] ?? 0 }}
                                </span>
                                <span aria-hidden="true" class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                            </div>
                            <p class="mt-1.5 text-xs font-semibold text-white">
                                Menunggu Approval
                            </p>
                            <p class="mt-0.5 text-[11px] text-sky-200 dark:text-blue-100">
                                Lihat ticket menunggu →
                            </p>
                        </a>

                        <a
                            href="{{ route('staff.tickets.history', ['status' => 'in_progress']) }}"
                            class="btn-interactive block rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 text-left text-slate-900 transition-colors hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:text-slate-100 dark:hover:border-sky-400 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-2xl font-semibold tabular-nums">
                                    {{ $staffStats['in_progress'] ?? 0 }}
                                </span>
                                <span aria-hidden="true" class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                            </div>
                            <p class="mt-1.5 text-xs font-semibold">
                                Sedang Dikerjakan
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                Lacak progres tim IT →
                            </p>
                        </a>

                        <a
                            href="{{ route('staff.tickets.history', ['status' => 'completed']) }}"
                            class="btn-interactive block rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 text-left text-slate-900 transition-colors hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:text-slate-100 dark:hover:border-sky-400 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-2xl font-semibold tabular-nums">
                                    {{ $staffStats['completed'] ?? 0 }}
                                </span>
                                <span aria-hidden="true" class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            </div>
                            <p class="mt-1.5 text-xs font-semibold">
                                Selesai
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                Lihat ticket selesai →
                            </p>
                        </a>

                        <a
                            href="{{ route('staff.notifications.index') }}"
                            class="btn-interactive block rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 text-left text-slate-900 transition-colors hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:text-slate-100 dark:hover:border-sky-400 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-2xl font-semibold tabular-nums">
                                    {{ $staffStats['notifications'] ?? 0 }}
                                </span>
                                <span aria-hidden="true" class="h-2.5 w-2.5 rounded-full bg-orange-500 dark:bg-orange-400"></span>
                            </div>
                            <p class="mt-1.5 text-xs font-semibold">
                                Notifikasi
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                Pembaruan status &amp; keputusan →
                            </p>
                        </a>
                    </div>
                </section>

                {{-- Bottom Left Card: Notifikasi Terbaru --}}
                <section aria-labelledby="staff-notif-heading" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
                    <div class="flex items-center justify-between gap-3 border-b border-ws-light-border pb-3.5 dark:border-ws-border">
                        <h2 id="staff-notif-heading" class="text-sm font-semibold text-mnc-navy dark:text-slate-100">
                            Notifikasi Terbaru
                        </h2>
                        <a
                            href="{{ route('staff.notifications.index') }}"
                            class="text-xs font-medium text-mnc-navy hover:text-mnc-blue hover:underline dark:text-sky-300"
                        >
                            Lihat semua
                        </a>
                    </div>

                    @if (($staffRecentNotifications ?? collect())->isEmpty())
                        <div class="mt-4 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-5 text-center dark:border-ws-border dark:bg-ws-canvas/60">
                            <p class="text-xs font-medium text-slate-700 dark:text-slate-300">
                                Belum ada notifikasi terbaru untuk akun Anda.
                            </p>
                        </div>
                    @else
                        <ul class="mt-2 divide-y divide-ws-light-border dark:divide-ws-border">
                            @foreach ($staffRecentNotifications as $notification)
                                @php
                                    $isUnread = in_array((int) $notification->id, $unreadNotificationIds ?? [], true);
                                @endphp
                                <li class="py-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-mono text-xs font-semibold text-mnc-navy dark:text-sky-300">
                                                {{ $notification->ticket?->ticket_code ?? 'Notifikasi' }}
                                            </span>
                                            @if ($isUnread)
                                                <span class="inline-flex items-center rounded-full bg-rose-700 px-2 py-0.5 text-[10px] font-semibold text-white dark:bg-rose-500 dark:text-slate-950">
                                                    Baru
                                                </span>
                                            @endif
                                        </div>
                                        <span class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                            {{ $notification->sent_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                        </span>
                                    </div>
                                    <p class="mt-1 line-clamp-2 text-xs text-slate-700 dark:text-slate-200">
                                        {{ $notification->message }}
                                    </p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            {{-- Right Column: Contrasting Framed Workspace Panel for Active & Latest Tickets --}}
            <section
                aria-labelledby="staff-active-tickets-heading"
                class="min-w-0 rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 xl:col-span-7 dark:border-[#243B64] dark:bg-[#121F38]"
            >
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <h2
                            id="staff-active-tickets-heading"
                            class="text-base font-semibold text-mnc-navy dark:text-slate-100"
                        >
                            Ticket Aktif &amp; Terbaru
                        </h2>
                        <span
                            class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300"
                            x-text="visibleCount"
                        >
                            {{ $staffTicketsList->count() }}
                        </span>
                    </div>

                    <a
                        href="{{ route('staff.tickets.history') }}"
                        class="text-xs font-semibold text-mnc-navy hover:text-mnc-blue hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-sky-300 dark:hover:text-sky-200 dark:focus-visible:ring-sky-400"
                    >
                        Buka History Ticket →
                    </a>
                </div>

                {{-- Pill Segmented Status Switcher + Compact Search --}}
                <div class="mt-4 flex flex-col gap-3">
                    <div class="flex flex-wrap items-center gap-1 rounded-xl bg-ws-surface p-1 dark:bg-ws-canvas" role="tablist" aria-label="Filter status ticket">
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
                                    ? 'bg-amber-400 text-slate-950 font-semibold'
                                    : 'text-slate-300 hover:text-white'"
                                class="btn-interactive inline-flex min-h-[34px] items-center gap-1.5 rounded-lg px-3 py-1 text-xs focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                            >
                                <span>{{ $tab['label'] }}</span>
                                <span
                                    class="font-mono text-[11px] tabular-nums opacity-85"
                                    x-text="countByGroup('{{ $tab['key'] }}')"
                                ></span>
                            </button>
                        @endforeach
                    </div>

                    <div class="relative">
                        <label for="table-ticket-filter" class="sr-only">Saring daftar ticket</label>
                        <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500 dark:text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                            </svg>
                        </span>
                        <input
                            id="table-ticket-filter"
                            type="search"
                            x-model="searchQuery"
                            autocomplete="off"
                            placeholder="Filter kode, subjek, kategori, aplikasi..."
                            class="h-10 w-full rounded-xl border border-[#C9DAF5] bg-white pl-9 pr-3 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:outline-none focus:ring-1 focus:ring-mnc-blue dark:border-[#243B64] dark:bg-[#0B1325] dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                        />
                    </div>
                </div>

                @if ($staffTicketsList->isEmpty())
                    <div class="mt-5 rounded-xl border border-[#D6E2F5] bg-white px-6 py-10 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                            Belum ada ticket yang Anda ajukan.
                        </p>
                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                            Buat ticket baru untuk mengajukan bantuan ERP, penambahan fitur, atau aplikasi baru.
                        </p>
                        <a
                            href="{{ route('staff.tickets.create') }}"
                            class="btn-interactive mt-4 inline-flex min-h-[38px] items-center justify-center gap-1.5 rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                        >
                            <span aria-hidden="true">+</span>
                            <span>Buat Ticket Baru</span>
                        </a>
                    </div>
                @else
                    <div
                        x-show="visibleCount === 0"
                        x-cloak
                        class="mt-5 rounded-xl border border-[#D6E2F5] bg-white px-6 py-10 text-center dark:border-[#22365A] dark:bg-[#0B1325]"
                    >
                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                            Tidak ada ticket yang sesuai dengan filter saat ini.
                        </p>
                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                            Ubah tab status atau bersihkan kata kunci pencarian untuk menampilkan seluruh ticket.
                        </p>
                        <button
                            type="button"
                            x-on:click="resetFilters()"
                            class="btn-interactive mt-4 inline-flex min-h-[38px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover"
                        >
                            Reset Filter
                        </button>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-3.5 md:grid-cols-2">
                        @foreach ($staffTicketsList as $ticket)
                            @php
                                $stage = $ticket->workflowStage();
                            @endphp
                            <article
                                x-show="matches({{ (int) $ticket->id }})"
                                class="flex flex-col justify-between gap-3 rounded-xl border border-[#D6E2F5] bg-white p-4 transition-colors hover:border-mnc-blue dark:border-[#22365A] dark:bg-[#0B1325] dark:hover:border-sky-400"
                            >
                                <div class="space-y-2.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                            #{{ $ticket->ticket_code }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $ticket->workStatusBadgeClass() }}">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 shrink-0 rounded-full {{ $stage['dotClass'] }}"></span>
                                            <span>{{ $ticket->workStatusLabel() }}</span>
                                        </span>
                                    </div>

                                    <div>
                                        <a
                                            href="{{ route('staff.tickets.show', $ticket) }}"
                                            class="line-clamp-2 text-sm font-semibold text-slate-900 hover:text-mnc-blue hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-slate-100 dark:hover:text-sky-300"
                                        >
                                            {{ $ticket->title }}
                                        </a>
                                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                            {{ $ticket->service_category ?: 'Umum' }}
                                            @if ($ticket->resolvedApplicationName())
                                                · {{ $ticket->resolvedApplicationName() }}
                                            @endif
                                        </p>
                                    </div>

                                    <div>
                                        <div class="mb-1 flex items-center justify-between text-[11px]">
                                            <span class="font-medium text-slate-600 dark:text-slate-400">{{ $stage['step'] }}</span>
                                            <span class="font-mono tabular-nums text-slate-600 dark:text-slate-400">{{ $stage['percent'] }}%</span>
                                        </div>
                                        <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                                            <div class="h-full rounded-full {{ $stage['barClass'] }}" style="width: {{ $stage['percent'] }}%;"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-2 border-t border-ws-light-border pt-3 dark:border-ws-border">
                                    <span class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                        {{ $ticket->created_at?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}
                                    </span>
                                    <a
                                        href="{{ route('staff.tickets.show', $ticket) }}"
                                        class="btn-interactive inline-flex min-h-[34px] items-center gap-1 rounded-lg bg-mnc-navy/10 px-3 py-1 text-xs font-semibold text-mnc-navy hover:bg-mnc-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400/15 dark:text-sky-300 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                                    >
                                        <span>Detail</span>
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    @elseif ($isHeadOfIt)
        @php
            $itTrackedList = ($itHeadTrackedTickets ?? collect());
            $itTrackedMeta = $itTrackedList->map(function (\App\Models\Ticket $ticket): array {
                $stage = $ticket->workflowStage();

                return [
                    'id' => (int) $ticket->id,
                    'filter_group' => $stage['filterGroup'],
                    'search' => mb_strtolower(trim($ticket->ticket_code.' '.$ticket->title.' '.($ticket->user?->name ?? '').' '.($ticket->resolvedApplicationName() ?? '').' '.$ticket->workStatusLabel())),
                ];
            })->values()->all();

            $itHeadBars = [
                ['label' => 'Menunggu IT', 'count' => (int) ($itHeadStats['pending_approval'] ?? 0), 'highlight' => true, 'href' => route('it-head.tickets.index', ['filter' => 'belum_disetujui'])],
                ['label' => 'Review KSR', 'count' => (int) ($itHeadStats['pending_ksr'] ?? 0), 'highlight' => false, 'href' => route('it-head.tickets.index', ['filter' => 'disetujui'])],
                ['label' => 'Proses', 'count' => (int) ($itHeadStats['in_progress'] ?? 0), 'highlight' => false, 'href' => route('it-head.monitoring.index', ['label' => 'sedang_dikerjakan'])],
                ['label' => 'Selesai', 'count' => (int) ($itHeadStats['completed'] ?? 0), 'highlight' => false, 'href' => route('it-head.monitoring.index', ['label' => 'sudah_dikerjakan'])],
            ];
        @endphp

        <div class="space-y-5">
            @if (session('status'))
                <div
                    role="status"
                    aria-live="polite"
                    class="rounded-xl border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
                >
                    {{ session('status') }}
                </div>
            @endif

            <div
                x-data="{
                    items: @js($itTrackedMeta),
                    statusFilter: 'all',
                    searchQuery: '',
                    matches(id) {
                        const item = this.items.find((row) => row.id === id);
                        if (!item) return false;
                        const matchesStatus = this.statusFilter === 'all' || item.filter_group === this.statusFilter;
                        if (!matchesStatus) return false;
                        const q = this.searchQuery.trim().toLowerCase();
                        return !q || item.search.includes(q);
                    },
                    get visibleCount() {
                        const q = this.searchQuery.trim().toLowerCase();
                        return this.items.filter((item) => {
                            const matchesStatus = this.statusFilter === 'all' || item.filter_group === this.statusFilter;
                            return matchesStatus && (!q || item.search.includes(q));
                        }).length;
                    },
                    resetFilters() {
                        this.statusFilter = 'all';
                        this.searchQuery = '';
                    }
                }"
                class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12"
            >
                {{-- Left Column: Overview + Bar Chart + KPI Grid + History Tugas + Notifikasi --}}
                <div class="min-w-0 space-y-5 xl:col-span-5">
                    <section aria-label="Ringkasan Operasional Kepala Staff IT" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center rounded-ws-md border border-ws-light-border bg-ws-light-canvas px-2.5 py-0.5 text-xs font-medium text-mnc-navy dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300">
                                        {{ $roleLabel }}
                                    </span>
                                    <span class="font-mono text-[11px] text-slate-500 dark:text-slate-400">
                                        ID: {{ strtoupper($currentUser->username) }}
                                    </span>
                                </div>
                                <h1 class="mt-2 text-lg font-semibold text-mnc-navy dark:text-slate-100">
                                    Selamat Datang, {{ $currentUser->name }}!
                                </h1>
                                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                    {{ $roleWelcomeNote }}
                                </p>
                            </div>

                            <a
                                href="{{ route('it-head.tickets.create') }}"
                                class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center gap-1.5 rounded-xl bg-amber-500 px-3.5 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                            >
                                <span aria-hidden="true">+</span>
                                <span>Buat Ticket</span>
                            </a>
                        </div>

                        <x-status-bar-chart title="Distribusi Status Ticket" :bars="$itHeadBars" />

                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <a
                                href="{{ route('it-head.approvals.index') }}"
                                class="btn-interactive rounded-xl bg-mnc-navy p-4 text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-mnc-blue dark:hover:bg-blue-600 dark:focus-visible:ring-sky-400"
                            >
                                <p class="font-mono text-2xl font-semibold tabular-nums">
                                    {{ $itHeadStats['pending_approval'] ?? 0 }}
                                </p>
                                <p class="mt-1 text-xs font-semibold text-white">
                                    Menunggu Approval
                                </p>
                                <p class="mt-0.5 text-[11px] text-sky-200 dark:text-blue-100">
                                    Perlu tinjauan Kepala IT
                                </p>
                            </a>

                            <a
                                href="{{ route('it-head.monitoring.index', ['label' => 'sedang_dikerjakan']) }}"
                                class="btn-interactive rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 transition-colors hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                            >
                                <p class="font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                    {{ $itHeadStats['in_progress'] ?? 0 }}
                                </p>
                                <p class="mt-1 text-xs font-semibold text-slate-900 dark:text-slate-100">
                                    Sedang Dikerjakan
                                </p>
                                <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                    Monitoring tugas aktif →
                                </p>
                            </a>

                            <a
                                href="{{ route('it-head.monitoring.index', ['label' => 'sudah_dikerjakan']) }}"
                                class="btn-interactive rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 transition-colors hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                            >
                                <p class="font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                    {{ ($itHeadHistoryTasks ?? collect())->count() }}
                                </p>
                                <p class="mt-1 text-xs font-semibold text-slate-900 dark:text-slate-100">
                                    Tugas Selesai
                                </p>
                                <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                    Riwayat pengerjaan selesai
                                </p>
                            </a>

                            <a
                                href="{{ route('it-head.notifications.index') }}"
                                class="btn-interactive rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 transition-colors hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                            >
                                <p class="font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                    {{ ($itHeadNotifications ?? collect())->count() }}
                                </p>
                                <p class="mt-1 text-xs font-semibold text-slate-900 dark:text-slate-100">
                                    Notifikasi Masuk
                                </p>
                                <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                    Pemberitahuan ticket terbaru
                                </p>
                            </a>
                        </div>
                    </section>

                    {{-- History Tugas --}}
                    <section aria-labelledby="ithead-history-tugas-heading" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
                        <div class="flex items-center justify-between gap-2 border-b border-ws-light-border pb-3.5 dark:border-ws-border">
                            <div>
                                <h2 id="ithead-history-tugas-heading" class="text-sm font-semibold text-mnc-navy dark:text-slate-100">
                                    History Tugas
                                </h2>
                                <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">
                                    Seluruh history tugas yang pernah dikerjakan.
                                </p>
                            </div>
                        </div>

                        @if (($itHeadHistoryTasks ?? collect())->isEmpty())
                            <div class="mt-4 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-5 text-center dark:border-ws-border dark:bg-ws-canvas/60">
                                <p class="text-xs font-medium text-slate-700 dark:text-slate-300">
                                    Belum ada history tugas yang selesai dikerjakan.
                                </p>
                            </div>
                        @else
                            <div class="mt-3 space-y-2.5">
                                @foreach ($itHeadHistoryTasks as $task)
                                    <article class="flex flex-col gap-2.5 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-3.5 sm:flex-row sm:items-center sm:justify-between dark:border-ws-border dark:bg-ws-canvas/60">
                                        <div class="min-w-0 space-y-0.5">
                                            <span class="font-mono text-xs font-semibold text-mnc-navy dark:text-sky-300">{{ $task->ticket_code }}</span>
                                            <h3 class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $task->title }}</h3>
                                            <p class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                                Selesai {{ $task->completed_at?->locale('id')->translatedFormat('d M Y, H:i') ?? 'Tidak tercatat' }}
                                            </p>
                                        </div>

                                        <a
                                            href="{{ route('it-head.monitoring.show', $task) }}"
                                            class="btn-interactive inline-flex min-h-[36px] shrink-0 items-center justify-center rounded-lg border border-ws-light-border bg-white px-3 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover"
                                        >
                                            Detail Tugas
                                        </a>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    {{-- Notifikasi --}}
                    <section aria-labelledby="ithead-notifikasi-heading" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
                        <div class="flex items-center justify-between gap-2 border-b border-ws-light-border pb-3.5 dark:border-ws-border">
                            <div>
                                <h2 id="ithead-notifikasi-heading" class="text-sm font-semibold text-mnc-navy dark:text-slate-100">
                                    Notifikasi
                                </h2>
                                <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">
                                    Detail notifikasi beserta opsi hapus notifikasi.
                                </p>
                            </div>
                            <a
                                href="{{ route('it-head.notifications.index') }}"
                                class="text-xs font-medium text-mnc-navy hover:text-mnc-blue hover:underline dark:text-sky-300"
                            >
                                Lihat semua
                            </a>
                        </div>

                        @if (($itHeadNotifications ?? collect())->isEmpty())
                            <div class="mt-4 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-5 text-center dark:border-ws-border dark:bg-ws-canvas/60">
                                <p class="text-xs font-medium text-slate-700 dark:text-slate-300">
                                    Belum ada notifikasi yang tersedia.
                                </p>
                            </div>
                        @else
                            <div class="mt-3 space-y-2.5">
                                @foreach ($itHeadNotifications as $notification)
                                    @php
                                        $isUnread = in_array((int) $notification->id, $unreadNotificationIds ?? [], true);
                                    @endphp
                                    <article class="space-y-2.5 rounded-xl border bg-ws-light-canvas/60 p-3.5 dark:bg-ws-canvas/60 {{ $isUnread ? 'border-mnc-blue/70 dark:border-sky-400/70' : 'border-ws-light-border dark:border-ws-border' }}">
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="font-mono text-xs font-semibold text-mnc-navy dark:text-sky-300">
                                                        {{ $notification->ticket?->ticket_code ?? 'Notifikasi Sistem' }}
                                                    </span>
                                                    @if ($isUnread)
                                                        <span class="inline-flex items-center rounded-full bg-rose-700 px-2 py-0.5 text-[10px] font-semibold text-white dark:bg-rose-500 dark:text-slate-950">
                                                            Baru
                                                        </span>
                                                    @endif
                                                </div>
                                                <span class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                                    {{ $notification->sent_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                                </span>
                                            </div>
                                            <p class="break-words text-xs text-slate-800 dark:text-slate-100">{{ $notification->message }}</p>
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                                Pengirim: {{ $notification->sender?->name ?? 'Administrator' }}
                                            </p>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2">
                                            <a
                                                href="{{ route('it-head.notifications.show', $notification) }}"
                                                class="btn-interactive inline-flex min-h-[36px] items-center justify-center rounded-lg border border-ws-light-border bg-white px-3 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover"
                                            >
                                                Detail Notifikasi
                                            </a>

                                            <button
                                                type="button"
                                                x-data=""
                                                x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-dash-notif-{{ $notification->id }}')"
                                                class="btn-interactive inline-flex min-h-[36px] items-center justify-center rounded-lg bg-rose-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                            >
                                                Hapus Notifikasi
                                            </button>

                                            <x-modal name="confirm-delete-dash-notif-{{ $notification->id }}" focusable>
                                                <form method="POST" action="{{ route('it-head.notifications.destroy', $notification) }}" class="p-6 dark:bg-ws-surface">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="redirect_to" value="dashboard">

                                                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">
                                                        Konfirmasi Hapus Notifikasi
                                                    </h2>

                                                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                                                        Apakah Anda yakin ingin menghapus notifikasi ini?
                                                    </p>

                                                    <div class="mt-6 flex flex-wrap justify-end gap-3">
                                                        <button
                                                            type="button"
                                                            x-on:click="$dispatch('close')"
                                                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl border border-ws-light-border bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-slate-100 dark:hover:bg-ws-hover"
                                                        >
                                                            Tidak
                                                        </button>

                                                        <button
                                                            type="submit"
                                                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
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

                {{-- Right Column: Contrasting Framed Workspace Panel for Ticket Tracker --}}
                <section
                    aria-labelledby="ithead-ticket-tracker-heading"
                    class="min-w-0 rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 xl:col-span-7 dark:border-[#243B64] dark:bg-[#121F38]"
                >
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <h2 id="ithead-ticket-tracker-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                                Ticket Tracker
                            </h2>
                            <span
                                class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300"
                                x-text="visibleCount"
                            >
                                {{ $itTrackedList->count() }}
                            </span>
                        </div>

                        <a
                            href="{{ route('it-head.approvals.index') }}"
                            class="text-xs font-semibold text-mnc-navy hover:text-mnc-blue hover:underline dark:text-sky-300"
                        >
                            Tinjau Permintaan →
                        </a>
                    </div>

                    <div class="mt-4 flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-1 rounded-xl bg-ws-surface p-1 dark:bg-ws-canvas" role="tablist" aria-label="Filter status ticket tracker">
                            @foreach ([
                                ['key' => 'all', 'label' => 'Semua'],
                                ['key' => 'pending', 'label' => 'Menunggu'],
                                ['key' => 'in_progress', 'label' => 'Sedang Dikerjakan'],
                                ['key' => 'completed', 'label' => 'Selesai'],
                            ] as $tab)
                                <button
                                    type="button"
                                    role="tab"
                                    x-on:click="statusFilter = '{{ $tab['key'] }}'"
                                    x-bind:aria-selected="(statusFilter === '{{ $tab['key'] }}').toString()"
                                    x-bind:class="statusFilter === '{{ $tab['key'] }}'
                                        ? 'bg-amber-400 text-slate-950 font-semibold'
                                        : 'text-slate-300 hover:text-white'"
                                    class="btn-interactive min-h-[34px] rounded-lg px-3 py-1 text-xs focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                                >
                                    {{ $tab['label'] }}
                                </button>
                            @endforeach
                        </div>

                        <div class="relative">
                            <label for="ithead-ticket-filter" class="sr-only">Saring ticket tracker</label>
                            <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500 dark:text-slate-400">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                                </svg>
                            </span>
                            <input
                                id="ithead-ticket-filter"
                                type="search"
                                x-model="searchQuery"
                                autocomplete="off"
                                placeholder="Cari kode ticket, subjek, pemohon, atau aplikasi..."
                                class="h-10 w-full rounded-xl border border-[#C9DAF5] bg-white pl-9 pr-3 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:outline-none focus:ring-1 focus:ring-mnc-blue dark:border-[#243B64] dark:bg-[#0B1325] dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                            />
                        </div>
                    </div>

                    @if ($itTrackedList->isEmpty())
                        <div class="mt-5 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                            <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                                Belum ada progres ticket yang tercatat.
                            </p>
                        </div>
                    @else
                        <div
                            x-show="visibleCount === 0"
                            x-cloak
                            class="mt-5 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]"
                        >
                            <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                                Tidak ada ticket yang sesuai dengan filter saat ini.
                            </p>
                            <button
                                type="button"
                                x-on:click="resetFilters()"
                                class="btn-interactive mt-3 inline-flex min-h-[38px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-surface dark:text-sky-300"
                            >
                                Reset Filter
                            </button>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-3.5 md:grid-cols-2">
                            @foreach ($itTrackedList as $ticket)
                                @php
                                    $stage = $ticket->workflowStage();
                                @endphp
                                <article
                                    x-show="matches({{ (int) $ticket->id }})"
                                    class="flex flex-col justify-between gap-3 rounded-xl border border-[#D6E2F5] bg-white p-4 transition-colors hover:border-mnc-blue dark:border-[#22365A] dark:bg-[#0B1325] dark:hover:border-sky-400"
                                >
                                    <div class="space-y-2.5">
                                        <div class="flex flex-wrap items-center justify-between gap-1.5">
                                            <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                                {{ $ticket->ticket_code }}
                                            </span>
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                @if ($ticket->urgencyLabel())
                                                    <span class="rounded-full border border-ws-light-border bg-ws-light-canvas px-2 py-0.5 text-[11px] font-medium text-slate-700 dark:border-ws-border dark:bg-ws-surface dark:text-slate-200">
                                                        {{ $ticket->urgencyLabel() }}
                                                    </span>
                                                @endif
                                                <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $ticket->workStatusBadgeClass() }}">
                                                    <span aria-hidden="true" class="h-1.5 w-1.5 shrink-0 rounded-full {{ $stage['dotClass'] }}"></span>
                                                    <span>{{ $ticket->workStatusLabel() }}</span>
                                                </span>
                                            </div>
                                        </div>

                                        <div>
                                            <h3 class="line-clamp-2 text-sm font-semibold text-slate-900 dark:text-slate-100">
                                                {{ $ticket->title }}
                                            </h3>
                                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                                Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                                                @if ($ticket->estimated_duration)
                                                    · Estimasi: {{ $ticket->estimated_duration }}
                                                @endif
                                            </p>
                                            <p class="mt-1 line-clamp-2 text-xs text-slate-700 dark:text-slate-300">
                                                <span class="font-semibold">{{ $ticket->isPendingApproval() || $ticket->isApprovedByItHead() ? 'Status pengajuan:' : 'Status pengerjaan:' }}</span>
                                                {{ $ticket->progress_note ?: $ticket->workStatusLabel() }}
                                            </p>
                                        </div>

                                        <div>
                                            <div class="mb-1 flex items-center justify-between text-[11px]">
                                                <span class="font-medium text-slate-600 dark:text-slate-400">{{ $stage['step'] }}</span>
                                                <span class="font-mono tabular-nums text-slate-600 dark:text-slate-400">{{ $stage['percent'] }}%</span>
                                            </div>
                                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                                                <div class="h-full rounded-full {{ $stage['barClass'] }}" style="width: {{ $stage['percent'] }}%;"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between gap-2 border-t border-ws-light-border pt-3 dark:border-ws-border">
                                        <span class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                            {{ $ticket->updated_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                        </span>
                                        <a
                                            href="{{ route('it-head.monitoring.show', $ticket) }}"
                                            class="btn-interactive inline-flex min-h-[34px] items-center gap-1 rounded-lg bg-mnc-navy/10 px-3 py-1 text-xs font-semibold text-mnc-navy hover:bg-mnc-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400/15 dark:text-sky-300 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                                        >
                                            <span>Detail Tugas</span>
                                            <span aria-hidden="true">→</span>
                                        </a>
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
