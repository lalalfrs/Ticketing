@php
    $currentUser = Auth::user();
    $trackedList = ($trackedTickets ?? collect());
    $trackedMeta = $trackedList->map(function (\App\Models\Ticket $ticket): array {
        $stage = $ticket->workflowStage();

        return [
            'id' => (int) $ticket->id,
            'filter_group' => $stage['filterGroup'],
            'search' => mb_strtolower(trim($ticket->ticket_code.' '.$ticket->title.' '.($ticket->user?->name ?? '').' '.($ticket->resolvedApplicationName() ?? '').' '.$ticket->workStatusLabel())),
        ];
    })->values()->all();

    $dewanBars = [
        ['label' => 'Menunggu', 'count' => (int) ($stats['pending_ksr'] ?? 0), 'highlight' => true, 'href' => route('dewan.tickets.index', ['filter' => 'belum_disetujui'])],
        ['label' => 'Proses', 'count' => (int) ($stats['in_progress'] ?? 0), 'highlight' => false, 'href' => route('dewan.tickets.index', ['filter' => 'disetujui'])],
        ['label' => 'Selesai', 'count' => (int) ($stats['completed'] ?? 0), 'highlight' => false, 'href' => route('dewan.history.index', ['status' => 'completed'])],
        ['label' => 'Ditolak', 'count' => (int) ($stats['rejected_ksr'] ?? 0), 'highlight' => false, 'href' => route('dewan.tickets.index', ['filter' => 'direject'])],
    ];
@endphp

<x-app-layout title="Dashboard Kepala KSR">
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
                items: @js($trackedMeta),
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
            {{-- Left Column: Overview + Chart + 2x2 KPIs + Notifikasi Terbaru --}}
            <div class="min-w-0 space-y-5 xl:col-span-5">
                <section aria-labelledby="fitur-dewan-heading" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center rounded-ws-md border border-ws-light-border bg-ws-light-canvas px-2.5 py-0.5 text-xs font-medium text-mnc-navy dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300">
                                    Kepala KSR
                                </span>
                                <span class="font-mono text-[11px] text-slate-500 dark:text-slate-400">
                                    ID: {{ strtoupper($currentUser->username) }}
                                </span>
                            </div>
                            <h1 id="fitur-dewan-heading" class="mt-2 text-lg font-semibold text-mnc-navy dark:text-slate-100">
                                Menu Utama Kepala KSR
                            </h1>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                Tinjau ticket kiriman Kepala Staff IT dan putuskan persetujuan permintaan.
                            </p>
                        </div>

                        <a
                            href="{{ route('dewan.approvals.index') }}"
                            class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl bg-amber-500 px-3.5 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                        >
                            Tinjau Permintaan
                        </a>
                    </div>

                    <x-status-bar-chart title="Distribusi Status Ticket" :bars="$dewanBars" />

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <a
                            href="{{ route('dewan.approvals.index') }}"
                            class="btn-interactive rounded-xl bg-mnc-navy p-4 text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-mnc-blue dark:hover:bg-blue-600 dark:focus-visible:ring-sky-400"
                        >
                            <p class="font-mono text-2xl font-semibold tabular-nums">
                                {{ $stats['pending_ksr'] }}
                            </p>
                            <p class="mt-1 text-xs font-semibold text-white">
                                Menunggu Keputusan
                            </p>
                            <p class="mt-0.5 text-[11px] text-sky-200 dark:text-blue-100">
                                Perlu persetujuan Kepala KSR
                            </p>
                        </a>

                        <a
                            href="{{ route('dewan.tickets.index') }}"
                            class="btn-interactive rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 transition-colors hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <p class="font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                {{ $stats['from_it_head'] }}
                            </p>
                            <p class="mt-1 text-xs font-semibold text-slate-900 dark:text-slate-100">
                                Manajemen Ticket
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                {{ $stats['in_progress'] }} proses · {{ $stats['rejected_ksr'] }} ditolak
                            </p>
                        </a>

                        <a
                            href="{{ route('dewan.history.index') }}"
                            class="btn-interactive rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 transition-colors hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <p class="font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                {{ $stats['history_total'] }}
                            </p>
                            <p class="mt-1 text-xs font-semibold text-slate-900 dark:text-slate-100">
                                History Ticket
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                Seluruh ticket tercatat
                            </p>
                        </a>

                        <a
                            href="{{ route('dewan.notifications.index') }}"
                            class="btn-interactive rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 transition-colors hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <p class="font-mono text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                {{ $stats['notifications_total'] }}
                            </p>
                            <p class="mt-1 text-xs font-semibold text-slate-900 dark:text-slate-100">
                                Manajemen Notifikasi
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                Notifikasi untuk Kepala KSR
                            </p>
                        </a>
                    </div>
                </section>

                {{-- Notifikasi Terbaru --}}
                <section aria-labelledby="dewan-notif-summary-heading" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
                    <div class="flex items-center justify-between gap-3 border-b border-ws-light-border pb-3.5 dark:border-ws-border">
                        <h2 id="dewan-notif-summary-heading" class="text-sm font-semibold text-mnc-navy dark:text-slate-100">
                            Notifikasi Terbaru
                        </h2>
                        <a
                            href="{{ route('dewan.notifications.index') }}"
                            class="text-xs font-medium text-mnc-navy hover:text-mnc-blue hover:underline dark:text-sky-300"
                        >
                            Kelola Notifikasi
                        </a>
                    </div>

                    @if ($recentNotifications->isEmpty())
                        <div class="mt-4 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-5 text-center dark:border-ws-border dark:bg-ws-canvas/60">
                            <p class="text-xs font-medium text-slate-700 dark:text-slate-300">
                                Belum ada notifikasi masuk saat ini.
                            </p>
                        </div>
                    @else
                        <div class="mt-3 space-y-2.5">
                            @foreach ($recentNotifications as $notification)
                                @php
                                    $isUnread = in_array((int) $notification->id, $unreadNotificationIds ?? [], true);
                                @endphp
                                <article class="flex flex-col gap-2.5 rounded-xl border bg-ws-light-canvas/60 p-3.5 sm:flex-row sm:items-center sm:justify-between dark:bg-ws-canvas/60 {{ $isUnread ? 'border-mnc-blue/70 dark:border-sky-400/70' : 'border-ws-light-border dark:border-ws-border' }}">
                                    <div class="min-w-0 space-y-0.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-mono text-xs font-semibold text-mnc-navy dark:text-sky-300">
                                                {{ $notification->ticket?->ticket_code ?? 'Notifikasi Umum' }}
                                            </span>
                                            @if ($isUnread)
                                                <span class="inline-flex items-center rounded-full bg-rose-700 px-2 py-0.5 text-[10px] font-semibold text-white dark:bg-rose-500 dark:text-slate-950">
                                                    Baru
                                                </span>
                                            @endif
                                        </div>
                                        <p class="line-clamp-2 break-words text-xs text-slate-800 dark:text-slate-100">
                                            {{ $notification->message }}
                                        </p>
                                        <p class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                            {{ $notification->sent_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                        </p>
                                    </div>
                                    <a
                                        href="{{ route('dewan.notifications.show', $notification) }}"
                                        class="btn-interactive inline-flex min-h-[36px] shrink-0 items-center justify-center rounded-lg border border-ws-light-border bg-white px-3 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover"
                                    >
                                        Detail
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            {{-- Right Column: Contrasting Framed Workspace Panels --}}
            <div class="min-w-0 space-y-5 xl:col-span-7">
                {{-- Permintaan Menunggu Persetujuan --}}
                <section
                    aria-labelledby="dewan-pending-summary-heading"
                    class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
                >
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <h2 id="dewan-pending-summary-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                                Permintaan Menunggu Persetujuan
                            </h2>
                            <span class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300">
                                {{ $recentPendingApprovals->count() }}
                            </span>
                        </div>
                        <a
                            href="{{ route('dewan.approvals.index') }}"
                            class="text-xs font-semibold text-mnc-navy hover:text-mnc-blue hover:underline dark:text-sky-300"
                        >
                            Lihat Semua →
                        </a>
                    </div>

                    @if ($recentPendingApprovals->isEmpty())
                        <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-6 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                            <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                                Belum ada permintaan ticket yang menunggu persetujuan Kepala KSR.
                            </p>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                Ticket akan muncul di sini setelah disetujui oleh Kepala Staff IT.
                            </p>
                        </div>
                    @else
                        <div class="mt-4 grid grid-cols-1 gap-3.5 md:grid-cols-2">
                            @foreach ($recentPendingApprovals as $ticket)
                                <article class="flex flex-col justify-between gap-3 rounded-xl border border-[#D6E2F5] bg-white p-4 transition-colors hover:border-mnc-blue dark:border-[#22365A] dark:bg-[#0B1325] dark:hover:border-sky-400">
                                    <div class="space-y-2">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-mono text-xs font-semibold text-mnc-navy dark:text-sky-300">
                                                {{ $ticket->ticket_code }}
                                            </span>
                                            <span class="rounded-full border border-indigo-600/40 bg-indigo-50 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-900 dark:border-indigo-400/50 dark:bg-indigo-950/60 dark:text-indigo-200">
                                                Menunggu KSR
                                            </span>
                                        </div>
                                        <h3 class="line-clamp-2 text-sm font-semibold text-slate-900 dark:text-slate-100">
                                            {{ $ticket->title }}
                                        </h3>
                                        <p class="text-xs text-slate-600 dark:text-slate-400">
                                            Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }} · Estimasi: {{ $ticket->estimated_duration ?: 'Belum diisi' }}
                                        </p>
                                    </div>

                                    <div class="border-t border-ws-light-border pt-3 dark:border-ws-border">
                                        <a
                                            href="{{ route('dewan.approvals.index', ['ticket' => $ticket->id]) }}"
                                            class="btn-interactive inline-flex min-h-[36px] w-full items-center justify-center rounded-lg bg-amber-500 px-3.5 py-1.5 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                                        >
                                            Tindak Lanjuti
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- Status Pengerjaan Ticket --}}
                <section
                    aria-labelledby="dewan-progress-tracker-heading"
                    class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
                >
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <h2 id="dewan-progress-tracker-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                                Status Pengerjaan Ticket
                            </h2>
                            <span
                                class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300"
                                x-text="visibleCount"
                            >
                                {{ $trackedList->count() }}
                            </span>
                        </div>
                        <a
                            href="{{ route('dewan.history.index') }}"
                            class="text-xs font-semibold text-mnc-navy hover:text-mnc-blue hover:underline dark:text-sky-300"
                        >
                            Lihat Semua Riwayat →
                        </a>
                    </div>

                    <div class="mt-4 flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-1 rounded-xl bg-ws-surface p-1 dark:bg-ws-canvas" role="tablist" aria-label="Filter status pengerjaan ticket">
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

                        <div class="relative">
                            <label for="dewan-ticket-filter" class="sr-only">Saring status pengerjaan ticket</label>
                            <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500 dark:text-slate-400">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                                </svg>
                            </span>
                            <input
                                id="dewan-ticket-filter"
                                type="search"
                                x-model="searchQuery"
                                autocomplete="off"
                                placeholder="Cari kode ticket, subjek, pemohon, atau aplikasi..."
                                class="h-10 w-full rounded-xl border border-[#C9DAF5] bg-white pl-9 pr-3 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:outline-none focus:ring-1 focus:ring-mnc-blue dark:border-[#243B64] dark:bg-[#0B1325] dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                            />
                        </div>
                    </div>

                    @if ($trackedList->isEmpty())
                        <div class="mt-5 rounded-xl border border-[#D6E2F5] bg-white p-6 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                            <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                                Belum ada ticket yang tercatat saat ini.
                            </p>
                        </div>
                    @else
                        <div
                            x-show="visibleCount === 0"
                            x-cloak
                            class="mt-5 rounded-xl border border-[#D6E2F5] bg-white p-6 text-center dark:border-[#22365A] dark:bg-[#0B1325]"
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
                            @foreach ($trackedList as $ticket)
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
                                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $ticket->workStatusBadgeClass() }}">
                                                <span aria-hidden="true" class="h-1.5 w-1.5 shrink-0 rounded-full {{ $stage['dotClass'] }}"></span>
                                                <span>{{ $ticket->workStatusLabel() }}</span>
                                            </span>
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
                                                <span class="font-semibold">Status pengerjaan:</span>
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
                                            href="{{ route('dewan.history.show', $ticket) }}"
                                            class="btn-interactive inline-flex min-h-[34px] items-center gap-1 rounded-lg bg-mnc-navy/10 px-3 py-1 text-xs font-semibold text-mnc-navy hover:bg-mnc-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400/15 dark:text-sky-300 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                                        >
                                            <span>Lihat Detail</span>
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
    </div>
</x-app-layout>
