@php
    $currentUser = Auth::user();
    $trackedList = $trackedTickets ?? collect();
    $trackedMeta = $trackedList->map(function (\App\Models\Ticket $ticket): array {
        $stage = $ticket->workflowStage();

        return [
            'id' => (int) $ticket->id,
            'filter_group' => $stage['filterGroup'],
            'search' => mb_strtolower(trim($ticket->ticket_code.' '.$ticket->title.' '.($ticket->user?->name ?? '').' '.($ticket->resolvedApplicationName() ?? '').' '.$ticket->workStatusLabel())),
        ];
    })->values()->all();

    $dewanPending = (int) ($stats['pending_ksr'] ?? 0);
    $dewanInProgress = (int) ($stats['in_progress'] ?? 0);
    $dewanCompleted = (int) ($stats['completed'] ?? 0);
    $dewanRejected = (int) ($stats['rejected_ksr'] ?? 0);
    $dewanTrackedTotal = $dewanPending + $dewanInProgress + $dewanCompleted + $dewanRejected;
    $dewanCompletionRate = $dewanTrackedTotal > 0 ? (int) round(($dewanCompleted / $dewanTrackedTotal) * 100) : 0;

    $todayLabel = now()->locale('id')->translatedFormat('d F Y');
    $currentYear = now()->format('Y');
@endphp

<x-app-layout title="Dashboard Kepala KSR">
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
        class="space-y-6 lg:space-y-8"
    >
        @if (session('status'))
            <div
                role="status"
                aria-live="polite"
                class="rounded-xl border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
            >
                {{ session('status') }}
            </div>
        @endif

        {{-- Band 1: Page Header --}}
        <x-sia-dashboard-header
            title="Dashboard Kepala KSR"
            :subtitle="$currentUser->name.' · Kepala KSR · ID '.strtoupper($currentUser->username)"
            :period-title="$currentYear"
            :period-subtitle="$todayLabel"
        />

        {{-- Band 2: 4 Color-Coded KPI Stat Cards --}}
        <section
            aria-label="Ringkasan Metrik Kepala KSR"
            class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
        >
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <x-sia-stat-card
                    label="Persetujuan Permintaan"
                    :value="$dewanPending"
                    caption="Perlu keputusan Kepala KSR"
                    :href="route('dewan.approvals.index')"
                    accent="rose"
                    icon="clock"
                />
                <x-sia-stat-card
                    label="Manajemen Ticket"
                    :value="(int) ($stats['from_it_head'] ?? 0)"
                    :caption="$dewanInProgress.' proses · '.$dewanRejected.' ditolak'"
                    :href="route('dewan.tickets.index')"
                    accent="violet"
                    icon="ticket"
                />
                <x-sia-stat-card
                    label="History Ticket"
                    :value="(int) ($stats['history_total'] ?? 0)"
                    caption="Seluruh ticket tercatat"
                    :href="route('dewan.history.index')"
                    accent="emerald"
                    icon="history"
                />
                <x-sia-stat-card
                    label="Manajemen Notifikasi"
                    :value="(int) ($stats['notifications_total'] ?? 0)"
                    caption="Notifikasi untuk Kepala KSR"
                    :href="route('dewan.notifications.index')"
                    accent="blue"
                    icon="bell"
                    :highlighted="true"
                />
            </div>
        </section>

        {{-- Band 3: Full-Width Primary Ticket Tracker --}}
        <section
            aria-labelledby="dewan-progress-tracker-heading"
            class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
        >
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                    <h2 id="dewan-progress-tracker-heading" class="text-lg font-semibold text-slate-900 sm:text-xl dark:text-slate-100">
                        Status Pengerjaan Ticket
                    </h2>
                    <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                        Ringkasan ticket kiriman Kepala Staff IT beserta progres pengerjaan terkininya.
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-3 self-start">
                    <a
                        href="{{ route('dewan.approvals.index') }}"
                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-mnc-navy px-4 py-2 text-xs font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                    >
                        Tinjau Permintaan
                    </a>
                    <div class="flex min-w-[68px] flex-col items-center justify-center rounded-xl border border-sky-200 bg-sky-50 px-3.5 py-2 text-sky-800 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-200">
                        <span class="text-[11px] font-medium">Total</span>
                        <span class="font-mono text-xl font-semibold leading-tight tabular-nums" x-text="visibleCount">
                            {{ $trackedList->count() }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Filter status pengerjaan ticket">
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
                                ? 'border-mnc-navy bg-mnc-navy text-white dark:border-sky-400 dark:bg-sky-400 dark:text-slate-950'
                                : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-slate-300 hover:bg-slate-100 dark:border-ws-border dark:bg-ws-canvas dark:text-slate-200 dark:hover:bg-ws-hover'"
                            class="btn-interactive min-h-[40px] rounded-xl border px-3.5 py-1.5 text-xs font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                        >
                            {{ $tab['label'] }}
                        </button>
                    @endforeach
                </div>

                <div class="relative w-full lg:max-w-sm">
                    <label for="dewan-ticket-filter" class="sr-only">Saring status pengerjaan ticket</label>
                    <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-500 dark:text-slate-400">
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
                        class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-3.5 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-1 focus:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    />
                </div>
            </div>

            @if ($trackedList->isEmpty())
                <div class="mt-5 rounded-xl border border-slate-200/80 bg-slate-50 px-6 py-8 text-center dark:border-ws-border dark:bg-ws-canvas/70">
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Belum ada ticket yang tercatat saat ini.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Ticket yang sudah diteruskan Kepala Staff IT akan muncul pada daftar ini.
                    </p>
                </div>
            @else
                <div
                    x-show="visibleCount === 0"
                    x-cloak
                    class="mt-5 rounded-xl border border-slate-200/80 bg-slate-50 px-6 py-8 text-center dark:border-ws-border dark:bg-ws-canvas/70"
                >
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Tidak ada ticket yang sesuai dengan filter saat ini.
                    </p>
                    <button
                        type="button"
                        x-on:click="resetFilters()"
                        class="btn-interactive mt-3 inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-mnc-navy hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300"
                    >
                        Reset Filter
                    </button>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-3.5 md:grid-cols-2">
                    @foreach ($trackedList as $ticket)
                        @php
                            $stage = $ticket->workflowStage();
                        @endphp
                        <article
                            x-show="matches({{ (int) $ticket->id }})"
                            class="flex flex-col justify-between gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 p-4 transition-colors hover:border-mnc-blue/50 hover:bg-white dark:border-ws-border dark:bg-ws-canvas/70 dark:hover:border-sky-400/60"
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

                            <div class="flex items-center justify-between gap-2 border-t border-slate-200/70 pt-3 dark:border-ws-border">
                                <span class="font-mono text-[11px] tabular-nums text-slate-600 dark:text-slate-400">
                                    {{ $ticket->updated_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                </span>
                                <a
                                    href="{{ route('dewan.history.show', $ticket) }}"
                                    class="btn-interactive inline-flex min-h-[38px] items-center rounded-lg bg-mnc-navy/10 px-3 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-mnc-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400/15 dark:text-sky-300 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                                >
                                    Lihat Detail
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <div aria-hidden="true" class="mt-5 h-1 w-full rounded-full bg-slate-100 dark:bg-ws-border"></div>
        </section>

        {{-- Band 4: 2-Column Progress & Pending Approvals Cards --}}
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            {{-- Left Card (Violet Accent): Distribusi Status Ticket --}}
            <section
                aria-labelledby="dewan-distribution-heading"
                class="flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
            >
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 id="dewan-distribution-heading" class="text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                                Distribusi Status Ticket
                            </h2>
                            <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                                Persentase penyelesaian dari seluruh ticket yang masuk ke Kepala KSR.
                            </p>
                        </div>

                        <div class="shrink-0 rounded-xl border border-violet-200 bg-violet-50 px-3.5 py-2 text-center text-violet-700 dark:border-violet-800 dark:bg-violet-950/60 dark:text-violet-300">
                            <p class="text-[11px] font-medium">Selesai</p>
                            <p class="font-mono text-lg font-semibold leading-tight tabular-nums">{{ $dewanCompletionRate }}%</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <div class="flex items-center justify-between text-xs font-medium text-slate-700 dark:text-slate-300">
                            <span>Progres Penyelesaian</span>
                            <span class="font-mono tabular-nums">{{ $dewanCompletionRate }}%</span>
                        </div>
                        <div
                            role="progressbar"
                            aria-label="Persentase penyelesaian ticket Kepala KSR"
                            aria-valuenow="{{ $dewanCompletionRate }}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-ws-canvas"
                        >
                            <div
                                class="h-full rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-500"
                                style="width: {{ $dewanCompletionRate }}%;"
                            ></div>
                        </div>
                        <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">
                            {{ $dewanPending }} menunggu keputusan · {{ $dewanInProgress }} proses · {{ $dewanCompleted }} selesai · {{ $dewanRejected }} ditolak.
                        </p>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-4">
                        <a href="{{ route('dewan.tickets.index', ['filter' => 'belum_disetujui']) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-center hover:border-violet-300 dark:border-ws-border dark:bg-ws-canvas">
                            <span class="block font-mono text-sm font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $dewanPending }}</span>
                            <span class="text-[11px] text-slate-600 dark:text-slate-400">Menunggu</span>
                        </a>
                        <a href="{{ route('dewan.tickets.index', ['filter' => 'disetujui']) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-center hover:border-violet-300 dark:border-ws-border dark:bg-ws-canvas">
                            <span class="block font-mono text-sm font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $dewanInProgress }}</span>
                            <span class="text-[11px] text-slate-600 dark:text-slate-400">Proses</span>
                        </a>
                        <a href="{{ route('dewan.history.index', ['status' => 'completed']) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-center hover:border-violet-300 dark:border-ws-border dark:bg-ws-canvas">
                            <span class="block font-mono text-sm font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $dewanCompleted }}</span>
                            <span class="text-[11px] text-slate-600 dark:text-slate-400">Selesai</span>
                        </a>
                        <a href="{{ route('dewan.tickets.index', ['filter' => 'direject']) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-center hover:border-violet-300 dark:border-ws-border dark:bg-ws-canvas">
                            <span class="block font-mono text-sm font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $dewanRejected }}</span>
                            <span class="text-[11px] text-slate-600 dark:text-slate-400">Ditolak</span>
                        </a>
                    </div>
                </div>

                <div class="mt-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <a
                            href="{{ route('dewan.tickets.index') }}"
                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-violet-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-700 dark:bg-violet-500 dark:text-slate-950 dark:hover:bg-violet-400"
                        >
                            Lihat Manajemen Ticket
                        </a>
                        <span class="text-xs text-slate-600 dark:text-slate-400">
                            Ringkasan &amp; status persetujuan
                        </span>
                    </div>
                    <div aria-hidden="true" class="mt-4 h-1 w-full rounded-full bg-gradient-to-r from-violet-500 to-fuchsia-500"></div>
                </div>
            </section>

            {{-- Right Card (Orange Accent): Permintaan Menunggu Persetujuan --}}
            <section
                aria-labelledby="dewan-pending-summary-heading"
                class="flex flex-col justify-between rounded-2xl border border-orange-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-orange-900/60 dark:bg-ws-surface"
            >
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 id="dewan-pending-summary-heading" class="text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                                Permintaan Menunggu Persetujuan
                            </h2>
                            <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                                Ticket kiriman Kepala Staff IT yang perlu keputusan Kepala KSR.
                            </p>
                        </div>

                        <div class="shrink-0 rounded-xl border border-orange-200 bg-orange-50 px-3.5 py-2 text-center text-orange-800 dark:border-orange-800 dark:bg-orange-950/60 dark:text-orange-300">
                            <p class="text-[11px] font-medium">Menunggu</p>
                            <p class="font-mono text-lg font-semibold leading-tight tabular-nums">{{ $recentPendingApprovals->count() }}</p>
                        </div>
                    </div>

                    @if ($recentPendingApprovals->isEmpty())
                        <div class="mt-5 rounded-xl border border-slate-200/80 bg-slate-50 p-5 text-center dark:border-ws-border dark:bg-ws-canvas/70">
                            <p class="text-xs font-medium text-slate-700 dark:text-slate-300">
                                Belum ada permintaan ticket yang menunggu persetujuan Kepala KSR.
                            </p>
                            <p class="mt-1 text-[11px] text-slate-600 dark:text-slate-400">
                                Ticket akan muncul di sini setelah disetujui oleh Kepala Staff IT.
                            </p>
                        </div>
                    @else
                        <ul class="mt-4 divide-y divide-slate-100 dark:divide-ws-border">
                            @foreach ($recentPendingApprovals->take(4) as $ticket)
                                <li class="flex items-center justify-between gap-3 py-2.5 first:pt-0">
                                    <div class="min-w-0">
                                        <span class="font-mono text-xs font-semibold text-mnc-navy dark:text-sky-300">{{ $ticket->ticket_code }}</span>
                                        <p class="truncate text-sm font-medium text-slate-900 dark:text-slate-100">{{ $ticket->title }}</p>
                                        <p class="truncate text-xs text-slate-600 dark:text-slate-400">
                                            {{ $ticket->user?->name ?? 'Tidak tercatat' }} · Estimasi: {{ $ticket->estimated_duration ?: 'Belum diisi' }}
                                        </p>
                                    </div>
                                    <a
                                        href="{{ route('dewan.approvals.index', ['ticket' => $ticket->id]) }}"
                                        class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-lg border border-orange-200 bg-orange-50 px-3 py-1.5 text-xs font-semibold text-orange-800 hover:bg-orange-100 dark:border-orange-800 dark:bg-orange-950/60 dark:text-orange-200 dark:hover:bg-orange-900/60"
                                    >
                                        Tindak Lanjuti
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="mt-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <a
                            href="{{ route('dewan.approvals.index') }}"
                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-orange-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-700 dark:bg-orange-400 dark:text-slate-950 dark:hover:bg-orange-300"
                        >
                            Buka Persetujuan
                        </a>
                        <span class="text-xs text-slate-600 dark:text-slate-400">
                            Setujui atau tolak permintaan
                        </span>
                    </div>
                    <div aria-hidden="true" class="mt-4 h-1 w-full rounded-full bg-gradient-to-r from-orange-500 to-amber-500"></div>
                </div>
            </section>
        </div>

        {{-- Band 5: Full-Width Clean List Card (Notifikasi Terbaru) --}}
        <section
            aria-labelledby="dewan-notif-summary-heading"
            class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
        >
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4 dark:border-ws-border">
                <div>
                    <h2 id="dewan-notif-summary-heading" class="text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                        Notifikasi Terbaru
                    </h2>
                    <p class="mt-0.5 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                        Pemberitahuan pengajuan dan pembaruan status ticket untuk Kepala KSR.
                    </p>
                </div>
                <a
                    href="{{ route('dewan.notifications.index') }}"
                    class="inline-flex min-h-[40px] items-center text-xs font-semibold text-mnc-navy hover:text-mnc-blue hover:underline dark:text-sky-300"
                >
                    Lihat semua &rarr;
                </a>
            </div>

            @if ($recentNotifications->isEmpty())
                <div class="mt-4 rounded-xl border border-slate-200/80 bg-slate-50 p-6 text-center dark:border-ws-border dark:bg-ws-canvas/70">
                    <p class="text-xs font-medium text-slate-700 dark:text-slate-300">
                        Belum ada notifikasi masuk saat ini.
                    </p>
                </div>
            @else
                <ul class="divide-y divide-slate-100 dark:divide-ws-border">
                    @foreach ($recentNotifications as $notification)
                        @php
                            $isUnread = in_array((int) $notification->id, $unreadNotificationIds ?? [], true);
                        @endphp
                        <li class="flex flex-col gap-3 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                            <div class="min-w-0 flex-1">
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
                                <p class="mt-1 line-clamp-2 break-words text-sm text-slate-800 dark:text-slate-200">
                                    {{ $notification->message }}
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-3">
                                <span class="font-mono text-xs tabular-nums text-slate-600 dark:text-slate-400">
                                    {{ $notification->sent_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                </span>
                                <a
                                    href="{{ route('dewan.notifications.show', $notification) }}"
                                    class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-slate-100 dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover"
                                >
                                    Detail
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Band 6: 3-Column Quick Action Cards --}}
        <nav aria-label="Akses Cepat Kepala KSR" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <x-sia-quick-card
                label="Persetujuan Permintaan"
                subtitle="Setujui atau tolak ticket menunggu"
                :href="route('dewan.approvals.index')"
                accent="violet"
                icon="approval"
            />
            <x-sia-quick-card
                label="Manajemen Ticket"
                subtitle="Kelola ticket dari Kepala Staff IT"
                :href="route('dewan.tickets.index')"
                accent="orange"
                icon="ticket"
            />
            <x-sia-quick-card
                label="History Ticket"
                subtitle="Lihat seluruh riwayat ticket"
                :href="route('dewan.history.index')"
                accent="teal"
                icon="history"
            />
        </nav>
    </div>
</x-app-layout>
