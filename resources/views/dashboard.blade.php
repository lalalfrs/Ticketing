@php
    $currentUser = Auth::user();
    $isAdmin = $currentUser->isAdmin();
    $isStaff = $currentUser->isStaff();
    $isHeadOfIt = $currentUser->isHeadOfIt();
    $roleLabel = $currentUser->roleLabel();
    $todayLabel = now()->locale('id')->translatedFormat('d F Y');
    $currentYear = now()->format('Y');
@endphp

<x-app-layout title="Dashboard">
    @if ($isAdmin)
        @php
            $adminTicketsList = $recentTickets ?? collect();
            $adminTicketMeta = $adminTicketsList->map(function (\App\Models\Ticket $ticket): array {
                $stage = $ticket->workflowStage();

                return [
                    'id' => (int) $ticket->id,
                    'filter_group' => $stage['filterGroup'],
                    'search' => mb_strtolower(trim($ticket->ticket_code.' '.$ticket->title.' '.($ticket->user?->name ?? '').' '.($ticket->resolvedApplicationName() ?? '').' '.$ticket->workStatusLabel())),
                ];
            })->values()->all();

            $adminPending = (int) ($adminStats['pending_tickets'] ?? 0);
            $adminInProgress = (int) ($adminStats['in_progress_tickets'] ?? 0);
            $adminCompleted = (int) ($adminStats['completed_tickets'] ?? 0);
            $adminRejected = (int) ($adminStats['rejected_tickets'] ?? 0);
            $adminTotalTickets = $adminPending + $adminInProgress + $adminCompleted + $adminRejected;
            $adminCompletionRate = $adminTotalTickets > 0 ? (int) round(($adminCompleted / $adminTotalTickets) * 100) : 0;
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
            class="space-y-6 lg:space-y-8"
        >
            {{-- Band 1: Page Header --}}
            <x-sia-dashboard-header
                title="Dashboard Administrator"
                :subtitle="'Selamat Datang, '.$currentUser->name.'! · '.$roleLabel"
                :period-title="$currentYear"
                :period-subtitle="$todayLabel"
            />

            {{-- Band 2: 4 Color-Coded KPI Stat Cards --}}
            <section
                aria-label="Ringkasan Metrik Administrator"
                class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
            >
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <x-sia-stat-card
                        label="Ticket In Progress"
                        :value="$adminInProgress"
                        caption="Masih dalam pengerjaan"
                        :href="route('admin.tickets.tracking', ['status' => 'in_progress'])"
                        accent="rose"
                        icon="progress"
                    />
                    <x-sia-stat-card
                        label="Ticket Selesai"
                        :value="$adminCompleted"
                        caption="Sudah dituntaskan"
                        :href="route('admin.tickets.history', ['status' => 'completed'])"
                        accent="violet"
                        icon="check"
                    />
                    <x-sia-stat-card
                        label="Total Notifikasi"
                        :value="(int) ($adminStats['total_notifications'] ?? 0)"
                        caption="Pemberitahuan sistem"
                        :href="route('admin.notifications.index')"
                        accent="emerald"
                        icon="bell"
                    />
                    <x-sia-stat-card
                        label="Total Pengguna"
                        :value="(int) ($adminStats['total_users'] ?? 0)"
                        caption="Akun aktif terdaftar"
                        :href="route('admin.users.index')"
                        accent="blue"
                        icon="users"
                        :highlighted="true"
                    />
                </div>
            </section>

            {{-- Band 3: Full-Width Primary Ticket Tracking Panel --}}
            <section
                aria-labelledby="progres-terbaru-heading"
                class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
            >
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <h2 id="progres-terbaru-heading" class="text-lg font-semibold text-slate-900 sm:text-xl dark:text-slate-100">
                            Progres Ticket Terbaru
                        </h2>
                        <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                            Ringkasan progres pengerjaan ticket terbaru di portal internal.
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-3 self-start">
                        <a
                            href="{{ route('admin.tickets.tracking') }}"
                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-mnc-navy px-4 py-2 text-xs font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                        >
                            Kelola Ticket Tracking
                        </a>
                        <div class="flex min-w-[68px] flex-col items-center justify-center rounded-xl border border-sky-200 bg-sky-50 px-3.5 py-2 text-sky-800 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-200">
                            <span class="text-[11px] font-medium">Total</span>
                            <span class="font-mono text-xl font-semibold leading-tight tabular-nums" x-text="visibleCount">
                                {{ $adminTicketsList->count() }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Filter status progres ticket">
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
                        <label for="admin-ticket-filter" class="sr-only">Saring progres ticket terbaru</label>
                        <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-500 dark:text-slate-400">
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
                            class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-3.5 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-1 focus:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                        />
                    </div>
                </div>

                @if ($adminTicketsList->isEmpty())
                    <div class="mt-5 rounded-xl border border-slate-200/80 bg-slate-50 px-6 py-8 text-center dark:border-ws-border dark:bg-ws-canvas/70">
                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                            Belum ada ticket yang tercatat saat ini.
                        </p>
                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                            Ticket baru dari Staff atau Kepala Staff IT akan muncul di sini setelah diajukan.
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
                        @foreach ($adminTicketsList as $ticket)
                            @php
                                $stage = $ticket->workflowStage();
                            @endphp
                            <article
                                x-show="matches({{ (int) $ticket->id }})"
                                class="flex flex-col justify-between gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 p-4 transition-colors hover:border-mnc-blue/50 hover:bg-white dark:border-ws-border dark:bg-ws-canvas/70 dark:hover:border-sky-400/60"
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
                                            <p class="mt-1.5 line-clamp-2 text-xs text-slate-700 dark:text-slate-300">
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

                                <div class="flex items-center justify-between gap-2 border-t border-slate-200/70 pt-3 dark:border-ws-border">
                                    <span class="font-mono text-[11px] tabular-nums text-slate-600 dark:text-slate-400">
                                        {{ $ticket->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                    </span>
                                    <a
                                        href="{{ $ticket->isCompleted() ? route('admin.tickets.show', $ticket) : route('admin.tickets.tracking') }}"
                                        class="btn-interactive inline-flex min-h-[38px] items-center rounded-lg bg-mnc-navy/10 px-3 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-mnc-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400/15 dark:text-sky-300 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                                    >
                                        {{ $ticket->isCompleted() ? 'Lihat Detail' : ($ticket->isInProgress() ? 'Update Progress' : 'Lihat Status') }}
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                <div aria-hidden="true" class="mt-5 h-1 w-full rounded-full bg-slate-100 dark:bg-ws-border"></div>
            </section>

            {{-- Band 4: 2-Column Progress & Activity Cards --}}
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                {{-- Left Card (Violet Accent): Penyelesaian Ticket --}}
                <section
                    aria-labelledby="admin-completion-heading"
                    class="flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
                >
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h2 id="admin-completion-heading" class="text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                                    Penyelesaian Ticket
                                </h2>
                                <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                                    Persentase penyelesaian seluruh ticket yang masuk ke sistem.
                                </p>
                            </div>

                            <div class="shrink-0 rounded-xl border border-violet-200 bg-violet-50 px-3.5 py-2 text-center text-violet-700 dark:border-violet-800 dark:bg-violet-950/60 dark:text-violet-300">
                                <p class="text-[11px] font-medium">Selesai</p>
                                <p class="font-mono text-lg font-semibold leading-tight tabular-nums">{{ $adminCompletionRate }}%</p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="flex items-center justify-between text-xs font-medium text-slate-700 dark:text-slate-300">
                                <span>Progres Penyelesaian</span>
                                <span class="font-mono tabular-nums">{{ $adminCompletionRate }}%</span>
                            </div>
                            <div
                                role="progressbar"
                                aria-label="Persentase penyelesaian ticket"
                                aria-valuenow="{{ $adminCompletionRate }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-ws-canvas"
                            >
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-500"
                                    style="width: {{ $adminCompletionRate }}%;"
                                ></div>
                            </div>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">
                                @if ($adminTotalTickets > 0)
                                    {{ $adminCompleted }} dari {{ $adminTotalTickets }} ticket selesai ({{ $adminPending }} menunggu, {{ $adminInProgress }} proses, {{ $adminRejected }} ditolak).
                                @else
                                    Belum ada ticket yang tercatat untuk dihitung progres penyelesaiannya.
                                @endif
                            </p>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-4">
                            <a href="{{ route('admin.tickets.tracking', ['status' => 'pending']) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-center hover:border-violet-300 dark:border-ws-border dark:bg-ws-canvas">
                                <span class="block font-mono text-sm font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $adminPending }}</span>
                                <span class="text-[11px] text-slate-600 dark:text-slate-400">Menunggu</span>
                            </a>
                            <a href="{{ route('admin.tickets.tracking', ['status' => 'in_progress']) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-center hover:border-violet-300 dark:border-ws-border dark:bg-ws-canvas">
                                <span class="block font-mono text-sm font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $adminInProgress }}</span>
                                <span class="text-[11px] text-slate-600 dark:text-slate-400">Proses</span>
                            </a>
                            <a href="{{ route('admin.tickets.history', ['status' => 'completed']) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-center hover:border-violet-300 dark:border-ws-border dark:bg-ws-canvas">
                                <span class="block font-mono text-sm font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $adminCompleted }}</span>
                                <span class="text-[11px] text-slate-600 dark:text-slate-400">Selesai</span>
                            </a>
                            <a href="{{ route('admin.tickets.history', ['status' => 'rejected']) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-center hover:border-violet-300 dark:border-ws-border dark:bg-ws-canvas">
                                <span class="block font-mono text-sm font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $adminRejected }}</span>
                                <span class="text-[11px] text-slate-600 dark:text-slate-400">Ditolak</span>
                            </a>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <a
                                href="{{ route('admin.tickets.history') }}"
                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-violet-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-700 dark:bg-violet-500 dark:text-slate-950 dark:hover:bg-violet-400"
                            >
                                Lihat History Ticket
                            </a>
                            <span class="text-xs text-slate-600 dark:text-slate-400">
                                Ringkasan &amp; riwayat lengkap
                            </span>
                        </div>
                        <div aria-hidden="true" class="mt-4 h-1 w-full rounded-full bg-gradient-to-r from-violet-500 to-fuchsia-500"></div>
                    </div>
                </section>

                {{-- Right Card (Orange Accent): Aktivitas Pengguna Terbaru --}}
                <section
                    aria-labelledby="admin-logs-heading"
                    class="flex flex-col justify-between rounded-2xl border border-orange-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-orange-900/60 dark:bg-ws-surface"
                >
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h2 id="admin-logs-heading" class="text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                                    Aktivitas Pengguna Terbaru
                                </h2>
                                <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                                    Rekaman tindakan dan route web dari seluruh role pengguna.
                                </p>
                            </div>

                            <div class="shrink-0 rounded-xl border border-orange-200 bg-orange-50 px-3.5 py-2 text-center text-orange-800 dark:border-orange-800 dark:bg-orange-950/60 dark:text-orange-300">
                                <p class="text-[11px] font-medium">Terbaru</p>
                                <p class="font-mono text-lg font-semibold leading-tight tabular-nums">{{ ($recentLogs ?? collect())->count() }}</p>
                            </div>
                        </div>

                        @if (($recentLogs ?? collect())->isEmpty())
                            <div class="mt-5 rounded-xl border border-slate-200/80 bg-slate-50 p-5 text-center dark:border-ws-border dark:bg-ws-canvas/70">
                                <p class="text-xs font-medium text-slate-700 dark:text-slate-300">
                                    Belum ada catatan aktivitas pengguna.
                                </p>
                            </div>
                        @else
                            <ul class="mt-4 divide-y divide-slate-100 dark:divide-ws-border">
                                @foreach ($recentLogs->take(4) as $log)
                                    <li class="flex items-start justify-between gap-3 py-2.5 first:pt-0">
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <p class="truncate text-xs font-semibold text-slate-900 dark:text-slate-100">
                                                    {{ $log->user?->name ?? 'Pengguna Terhapus' }}
                                                </p>
                                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-slate-700 dark:bg-ws-canvas dark:text-sky-300">
                                                    {{ $log->user?->roleBadgeLabel() ?? 'STAFF' }}
                                                </span>
                                            </div>
                                            <p class="mt-0.5 truncate text-xs text-slate-600 dark:text-slate-300">
                                                {{ $log->resolvedDescription() }}
                                            </p>
                                            <p class="mt-0.5 truncate font-mono text-[11px] text-slate-500 dark:text-slate-400">
                                                {{ $log->resolvedPath() }}
                                            </p>
                                        </div>
                                        <span class="shrink-0 rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $log->actionBadgeClass() }}">
                                            {{ $log->actionLabel() }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="mt-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <a
                                href="{{ route('admin.activity-logs.index') }}"
                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-orange-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-700 dark:bg-orange-400 dark:text-slate-950 dark:hover:bg-orange-300"
                            >
                                Buka Activity Logs
                            </a>
                            <span class="text-xs text-slate-600 dark:text-slate-400">
                                Audit semua role &amp; route web
                            </span>
                        </div>
                        <div aria-hidden="true" class="mt-4 h-1 w-full rounded-full bg-gradient-to-r from-orange-500 to-amber-500"></div>
                    </div>
                </section>
            </div>

            {{-- Band 5: Full-Width Clean List Card (Notifikasi Terbaru) --}}
            <section
                aria-labelledby="admin-notif-heading"
                class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
            >
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4 dark:border-ws-border">
                    <div>
                        <h2 id="admin-notif-heading" class="text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                            Notifikasi Terbaru
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                            Pemberitahuan tindak lanjut dan keputusan ticket terbaru.
                        </p>
                    </div>
                    <a
                        href="{{ route('admin.notifications.index') }}"
                        class="inline-flex min-h-[40px] items-center text-xs font-semibold text-mnc-navy hover:text-mnc-blue hover:underline dark:text-sky-300"
                    >
                        Manajemen Notifikasi &rarr;
                    </a>
                </div>

                @if (($recentNotifications ?? collect())->isEmpty())
                    <div class="mt-4 rounded-xl border border-slate-200/80 bg-slate-50 p-6 text-center dark:border-ws-border dark:bg-ws-canvas/70">
                        <p class="text-xs font-medium text-slate-700 dark:text-slate-300">
                            Belum ada notifikasi yang dikirimkan.
                        </p>
                    </div>
                @else
                    <ul class="divide-y divide-slate-100 dark:divide-ws-border">
                        @foreach ($recentNotifications as $notification)
                            @php
                                $isUnread = in_array((int) $notification->id, $unreadNotificationIds ?? [], true);
                            @endphp
                            <li class="flex flex-col gap-1.5 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                                <div class="min-w-0 flex-1">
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
                                    <p class="mt-1 line-clamp-2 text-sm text-slate-800 dark:text-slate-200">
                                        {{ $notification->message }}
                                    </p>
                                </div>
                                <span class="shrink-0 font-mono text-xs tabular-nums text-slate-600 dark:text-slate-400">
                                    {{ $notification->sent_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Band 6: 3-Column Quick Action Cards --}}
            <nav aria-label="Akses Cepat Administrator" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <x-sia-quick-card
                    label="Ticket Tracking"
                    subtitle="Pantau dan perbarui progres ticket"
                    :href="route('admin.tickets.tracking')"
                    accent="violet"
                    icon="ticket"
                />
                <x-sia-quick-card
                    label="Manajemen Pengguna"
                    subtitle="Tambah dan kelola akun 4 role"
                    :href="route('admin.users.index')"
                    accent="orange"
                    icon="users"
                />
                <x-sia-quick-card
                    label="Manajemen Aplikasi"
                    subtitle="Kelola daftar sistem internal"
                    :href="route('applications.index')"
                    accent="teal"
                    icon="apps"
                />
            </nav>
        </div>
    @elseif ($isStaff)
        @php
            $staffTicketsList = $staffTickets ?? collect();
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

            $staffPending = (int) ($staffStats['pending_approval'] ?? 0);
            $staffInProgress = (int) ($staffStats['in_progress'] ?? 0);
            $staffCompleted = (int) ($staffStats['completed'] ?? 0);
            $staffRejected = (int) ($staffStats['rejected'] ?? 0);
            $staffTotal = (int) ($staffStats['total_tickets'] ?? ($staffPending + $staffInProgress + $staffCompleted + $staffRejected));
            $staffCompletionRate = $staffTotal > 0 ? (int) round(($staffCompleted / $staffTotal) * 100) : 0;
        @endphp

        <div
            x-data="{
                items: @js($staffTicketMeta),
                statusFilter: @js($staffInitialStatus ?? 'all'),
                searchQuery: @js($staffInitialQuery ?? ''),
                setFilter(filter) {
                    this.statusFilter = filter;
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
            class="space-y-6 lg:space-y-8"
        >
            {{-- Band 1: Page Header --}}
            <x-sia-dashboard-header
                title="Dashboard Staff"
                :subtitle="$currentUser->name.' · '.$roleLabel"
                :period-title="$currentYear"
                :period-subtitle="$todayLabel"
            />

            {{-- Band 2: 4 Color-Coded KPI Stat Cards --}}
            <section
                aria-label="Ringkasan Metrik Ticket Staff"
                class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
            >
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <x-sia-stat-card
                        label="Menunggu Approval"
                        :value="$staffPending"
                        caption="Dalam proses peninjauan"
                        :href="route('staff.tickets.history', ['status' => 'pending'])"
                        accent="rose"
                        icon="clock"
                    />
                    <x-sia-stat-card
                        label="Sedang Dikerjakan"
                        :value="$staffInProgress"
                        caption="Lacak progres tim IT"
                        :href="route('staff.tickets.history', ['status' => 'in_progress'])"
                        accent="violet"
                        icon="progress"
                    />
                    <x-sia-stat-card
                        label="Ticket Selesai"
                        :value="$staffCompleted"
                        caption="Selesai dikerjakan"
                        :href="route('staff.tickets.history', ['status' => 'completed'])"
                        accent="emerald"
                        icon="check"
                    />
                    <x-sia-stat-card
                        label="Ticket Ditolak"
                        :value="$staffRejected"
                        caption="Perlu peninjauan ulang"
                        :href="route('staff.tickets.history', ['status' => 'rejected'])"
                        accent="blue"
                        icon="rejected"
                        :highlighted="true"
                    />
                </div>
            </section>

            {{-- Band 3: Full-Width Primary Ticket Section --}}
            <section
                aria-labelledby="staff-active-tickets-heading"
                class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
            >
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <h2 id="staff-active-tickets-heading" class="text-lg font-semibold text-slate-900 sm:text-xl dark:text-slate-100">
                            Ticket Aktif &amp; Terbaru
                        </h2>
                        <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                            Ringkasan pengajuan ticket pribadi beserta progres pengerjaannya.
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-3 self-start">
                        <a
                            href="{{ route('staff.tickets.create') }}"
                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl bg-mnc-navy px-4 py-2 text-xs font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                        >
                            <span aria-hidden="true">+</span>
                            <span>Buat Ticket Baru</span>
                        </a>
                        <div class="flex min-w-[68px] flex-col items-center justify-center rounded-xl border border-sky-200 bg-sky-50 px-3.5 py-2 text-sky-800 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-200">
                            <span class="text-[11px] font-medium">Total</span>
                            <span class="font-mono text-xl font-semibold leading-tight tabular-nums" x-text="visibleCount">
                                {{ $staffTicketsList->count() }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Filter status ticket">
                        @foreach ([
                            ['key' => 'all', 'label' => 'Semua'],
                            ['key' => 'pending', 'label' => 'Menunggu Approval'],
                            ['key' => 'in_progress', 'label' => 'Sedang Dikerjakan'],
                            ['key' => 'completed', 'label' => 'Selesai'],
                        ] as $tab)
                            <button
                                type="button"
                                role="tab"
                                x-on:click="setFilter('{{ $tab['key'] }}')"
                                x-bind:aria-selected="(statusFilter === '{{ $tab['key'] }}').toString()"
                                x-bind:class="statusFilter === '{{ $tab['key'] }}'
                                    ? 'border-mnc-navy bg-mnc-navy text-white dark:border-sky-400 dark:bg-sky-400 dark:text-slate-950'
                                    : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-slate-300 hover:bg-slate-100 dark:border-ws-border dark:bg-ws-canvas dark:text-slate-200 dark:hover:bg-ws-hover'"
                                class="btn-interactive inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border px-3.5 py-1.5 text-xs font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                            >
                                <span>{{ $tab['label'] }}</span>
                                <span class="font-mono text-[11px] tabular-nums opacity-85" x-text="countByGroup('{{ $tab['key'] }}')"></span>
                            </button>
                        @endforeach
                    </div>

                    <div class="relative w-full lg:max-w-sm">
                        <label for="table-ticket-filter" class="sr-only">Saring daftar ticket</label>
                        <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-500 dark:text-slate-400">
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
                            class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-3.5 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-1 focus:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                        />
                    </div>
                </div>

                @if ($staffTicketsList->isEmpty())
                    <div class="mt-5 rounded-xl border border-slate-200/80 bg-slate-50 px-6 py-8 text-center dark:border-ws-border dark:bg-ws-canvas/70">
                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                            Belum ada ticket yang Anda ajukan.
                        </p>
                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                            Ajukan ticket baru untuk permintaan bantuan ERP, penambahan fitur, atau aplikasi baru.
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
                        @foreach ($staffTicketsList as $ticket)
                            @php
                                $stage = $ticket->workflowStage();
                            @endphp
                            <article
                                x-show="matches({{ (int) $ticket->id }})"
                                class="flex flex-col justify-between gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 p-4 transition-colors hover:border-mnc-blue/50 hover:bg-white dark:border-ws-border dark:bg-ws-canvas/70 dark:hover:border-sky-400/60"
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

                                <div class="flex items-center justify-between gap-2 border-t border-slate-200/70 pt-3 dark:border-ws-border">
                                    <span class="font-mono text-[11px] tabular-nums text-slate-600 dark:text-slate-400">
                                        {{ $ticket->created_at?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}
                                    </span>
                                    <a
                                        href="{{ route('staff.tickets.show', $ticket) }}"
                                        class="btn-interactive inline-flex min-h-[38px] items-center rounded-lg bg-mnc-navy/10 px-3 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-mnc-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400/15 dark:text-sky-300 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                                    >
                                        Detail
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                <div aria-hidden="true" class="mt-5 h-1 w-full rounded-full bg-slate-100 dark:bg-ws-border"></div>
            </section>

            {{-- Band 4: 2-Column Progress & Summary Cards --}}
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                {{-- Left Card (Violet Accent): Distribusi Status Ticket --}}
                <section
                    aria-labelledby="staff-distribution-heading"
                    class="flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
                >
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h2 id="staff-distribution-heading" class="text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                                    Distribusi Status Ticket
                                </h2>
                                <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                                    Persentase penyelesaian dari seluruh ticket yang Anda ajukan.
                                </p>
                            </div>

                            <div class="shrink-0 rounded-xl border border-violet-200 bg-violet-50 px-3.5 py-2 text-center text-violet-700 dark:border-violet-800 dark:bg-violet-950/60 dark:text-violet-300">
                                <p class="text-[11px] font-medium">Selesai</p>
                                <p class="font-mono text-lg font-semibold leading-tight tabular-nums">{{ $staffCompletionRate }}%</p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="flex items-center justify-between text-xs font-medium text-slate-700 dark:text-slate-300">
                                <span>Progres</span>
                                <span class="font-mono tabular-nums">{{ $staffCompletionRate }}%</span>
                            </div>
                            <div
                                role="progressbar"
                                aria-label="Persentase penyelesaian ticket Anda"
                                aria-valuenow="{{ $staffCompletionRate }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-ws-canvas"
                            >
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-500"
                                    style="width: {{ $staffCompletionRate }}%;"
                                ></div>
                            </div>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">
                                @if ($staffTotal > 0)
                                    {{ $staffCompleted }} dari {{ $staffTotal }} ticket selesai diproses.
                                @else
                                    Belum ada ticket pribadi yang tercatat.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <a
                                href="{{ route('staff.tickets.history') }}"
                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-violet-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-700 dark:bg-violet-500 dark:text-slate-950 dark:hover:bg-violet-400"
                            >
                                Buka History Ticket
                            </a>
                            <span class="text-xs text-slate-600 dark:text-slate-400">
                                Lihat ringkasan &amp; pelacakan
                            </span>
                        </div>
                        <div aria-hidden="true" class="mt-4 h-1 w-full rounded-full bg-gradient-to-r from-violet-500 to-fuchsia-500"></div>
                    </div>
                </section>

                {{-- Right Card (Orange Accent): Ringkasan Pengajuan --}}
                <section
                    aria-labelledby="staff-total-card-heading"
                    class="flex flex-col justify-between rounded-2xl border border-orange-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-orange-900/60 dark:bg-ws-surface"
                >
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h2 id="staff-total-card-heading" class="text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                                    Total Pengajuan Ticket
                                </h2>
                                <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                                    Jumlah ticket layanan yang pernah Anda kirimkan.
                                </p>
                            </div>

                            <div class="shrink-0 rounded-xl border border-orange-200 bg-orange-50 px-3.5 py-2 text-center text-orange-800 dark:border-orange-800 dark:bg-orange-950/60 dark:text-orange-300">
                                <p class="text-[11px] font-medium">Notifikasi</p>
                                <p class="font-mono text-lg font-semibold leading-tight tabular-nums">{{ (int) ($staffStats['notifications'] ?? 0) }}</p>
                            </div>
                        </div>

                        <p class="mt-5 font-mono text-4xl font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                            {{ $staffTotal }}
                        </p>
                        <p class="mt-1.5 text-xs text-slate-600 dark:text-slate-400">
                            Pastikan kategori layanan dan aplikasi terkait dipilih dengan tepat agar persetujuan lebih cepat.
                        </p>
                    </div>

                    <div class="mt-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <a
                                href="{{ route('staff.tickets.create') }}"
                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-orange-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-700 dark:bg-orange-400 dark:text-slate-950 dark:hover:bg-orange-300"
                            >
                                Ajukan Ticket Baru
                            </a>
                            <a
                                href="{{ route('staff.notifications.index') }}"
                                class="text-xs font-medium text-slate-700 hover:text-mnc-blue hover:underline dark:text-slate-300 dark:hover:text-sky-300"
                            >
                                Lihat semua notifikasi
                            </a>
                        </div>
                        <div aria-hidden="true" class="mt-4 h-1 w-full rounded-full bg-gradient-to-r from-orange-500 to-amber-500"></div>
                    </div>
                </section>
            </div>

            {{-- Band 5: Full-Width Clean List Card (Notifikasi Terbaru) --}}
            <section
                aria-labelledby="staff-notif-heading"
                class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
            >
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4 dark:border-ws-border">
                    <div>
                        <h2 id="staff-notif-heading" class="text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                            Notifikasi Terbaru
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                            Pembaruan status persetujuan dan pengerjaan ticket pribadi Anda.
                        </p>
                    </div>
                    <a
                        href="{{ route('staff.notifications.index') }}"
                        class="inline-flex min-h-[40px] items-center text-xs font-semibold text-mnc-navy hover:text-mnc-blue hover:underline dark:text-sky-300"
                    >
                        Lihat semua &rarr;
                    </a>
                </div>

                @if (($staffRecentNotifications ?? collect())->isEmpty())
                    <div class="mt-4 rounded-xl border border-slate-200/80 bg-slate-50 p-6 text-center dark:border-ws-border dark:bg-ws-canvas/70">
                        <p class="text-xs font-medium text-slate-700 dark:text-slate-300">
                            Belum ada notifikasi terbaru untuk akun Anda.
                        </p>
                    </div>
                @else
                    <ul class="divide-y divide-slate-100 dark:divide-ws-border">
                        @foreach ($staffRecentNotifications as $notification)
                            @php
                                $isUnread = in_array((int) $notification->id, $unreadNotificationIds ?? [], true);
                            @endphp
                            <li class="flex flex-col gap-1.5 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                                <div class="min-w-0 flex-1">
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
                                    <p class="mt-1 line-clamp-2 text-sm text-slate-800 dark:text-slate-200">
                                        {{ $notification->message }}
                                    </p>
                                </div>
                                <span class="shrink-0 font-mono text-xs tabular-nums text-slate-600 dark:text-slate-400">
                                    {{ $notification->sent_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Band 6: 3-Column Quick Action Cards --}}
            <nav aria-label="Akses Cepat Staff" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <x-sia-quick-card
                    label="Membuat Ticket"
                    subtitle="Ajukan permintaan layanan baru"
                    :href="route('staff.tickets.create')"
                    accent="violet"
                    icon="plus"
                />
                <x-sia-quick-card
                    label="History Ticket"
                    subtitle="Pantau riwayat dan status ticket"
                    :href="route('staff.tickets.history')"
                    accent="orange"
                    icon="history"
                />
                <x-sia-quick-card
                    label="Pusat Bantuan"
                    subtitle="Panduan penggunaan portal ERP"
                    :href="route('staff.help-center.index')"
                    accent="teal"
                    icon="help"
                />
            </nav>
        </div>
    @elseif ($isHeadOfIt)
        @php
            $itTrackedList = $itHeadTrackedTickets ?? collect();
            $itTrackedMeta = $itTrackedList->map(function (\App\Models\Ticket $ticket): array {
                $stage = $ticket->workflowStage();

                return [
                    'id' => (int) $ticket->id,
                    'filter_group' => $stage['filterGroup'],
                    'search' => mb_strtolower(trim($ticket->ticket_code.' '.$ticket->title.' '.($ticket->user?->name ?? '').' '.($ticket->resolvedApplicationName() ?? '').' '.$ticket->workStatusLabel())),
                ];
            })->values()->all();

            $itPending = (int) ($itHeadStats['pending_approval'] ?? 0);
            $itPendingKsr = (int) ($itHeadStats['pending_ksr'] ?? 0);
            $itInProgress = (int) ($itHeadStats['in_progress'] ?? 0);
            $itCompleted = (int) ($itHeadStats['completed'] ?? 0);
            $itRejected = (int) ($itHeadStats['rejected'] ?? 0);
            $itTotalTickets = $itPending + $itPendingKsr + $itInProgress + $itCompleted + $itRejected;
            $itCompletionRate = $itTotalTickets > 0 ? (int) round(($itCompleted / $itTotalTickets) * 100) : 0;
        @endphp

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
                title="Dashboard Kepala Staff IT"
                :subtitle="'Selamat Datang, '.$currentUser->name.'! · '.$roleLabel"
                :period-title="$currentYear"
                :period-subtitle="$todayLabel"
            />

            {{-- Band 2: 4 Color-Coded KPI Stat Cards --}}
            <section
                aria-label="Ringkasan Operasional Kepala Staff IT"
                class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
            >
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <x-sia-stat-card
                        label="Menunggu Approval"
                        :value="$itPending"
                        caption="Perlu tinjauan Kepala IT"
                        :href="route('it-head.approvals.index')"
                        accent="rose"
                        icon="clock"
                    />
                    <x-sia-stat-card
                        label="Sedang Dikerjakan"
                        :value="$itInProgress"
                        caption="Monitoring tugas aktif"
                        :href="route('it-head.monitoring.index', ['label' => 'sedang_dikerjakan'])"
                        accent="violet"
                        icon="progress"
                    />
                    <x-sia-stat-card
                        label="Tugas Selesai"
                        :value="($itHeadHistoryTasks ?? collect())->count()"
                        caption="Riwayat pengerjaan selesai"
                        :href="route('it-head.monitoring.index', ['label' => 'sudah_dikerjakan'])"
                        accent="emerald"
                        icon="check"
                    />
                    <x-sia-stat-card
                        label="Notifikasi Masuk"
                        :value="($itHeadNotifications ?? collect())->count()"
                        caption="Pemberitahuan ticket terbaru"
                        :href="route('it-head.notifications.index')"
                        accent="blue"
                        icon="bell"
                        :highlighted="true"
                    />
                </div>
            </section>

            {{-- Band 3: Full-Width Primary Ticket Tracker --}}
            <section
                aria-labelledby="ithead-ticket-tracker-heading"
                class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
            >
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <h2 id="ithead-ticket-tracker-heading" class="text-lg font-semibold text-slate-900 sm:text-xl dark:text-slate-100">
                            Ticket Tracker
                        </h2>
                        <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                            Pantau seluruh ticket dari pengajuan, persetujuan Kepala KSR, hingga selesai dikerjakan.
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-3 self-start">
                        <a
                            href="{{ route('it-head.tickets.create') }}"
                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl bg-mnc-navy px-4 py-2 text-xs font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                        >
                            <span aria-hidden="true">+</span>
                            <span>Buat Ticket</span>
                        </a>
                        <div class="flex min-w-[68px] flex-col items-center justify-center rounded-xl border border-sky-200 bg-sky-50 px-3.5 py-2 text-sky-800 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-200">
                            <span class="text-[11px] font-medium">Total</span>
                            <span class="font-mono text-xl font-semibold leading-tight tabular-nums" x-text="visibleCount">
                                {{ $itTrackedList->count() }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Filter status ticket tracker">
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
                                    ? 'border-mnc-navy bg-mnc-navy text-white dark:border-sky-400 dark:bg-sky-400 dark:text-slate-950'
                                    : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-slate-300 hover:bg-slate-100 dark:border-ws-border dark:bg-ws-canvas dark:text-slate-200 dark:hover:bg-ws-hover'"
                                class="btn-interactive min-h-[40px] rounded-xl border px-3.5 py-1.5 text-xs font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                            >
                                {{ $tab['label'] }}
                            </button>
                        @endforeach
                    </div>

                    <div class="relative w-full lg:max-w-sm">
                        <label for="ithead-ticket-filter" class="sr-only">Saring ticket tracker</label>
                        <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-500 dark:text-slate-400">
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
                            class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-3.5 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-1 focus:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                        />
                    </div>
                </div>

                @if ($itTrackedList->isEmpty())
                    <div class="mt-5 rounded-xl border border-slate-200/80 bg-slate-50 px-6 py-8 text-center dark:border-ws-border dark:bg-ws-canvas/70">
                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                            Belum ada progres ticket yang tercatat.
                        </p>
                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                            Ticket yang masuk dari Staff atau dibuat langsung akan tampil di sini.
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
                        @foreach ($itTrackedList as $ticket)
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
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            @if ($ticket->urgencyLabel())
                                                <span class="rounded-full border border-slate-200 bg-white px-2 py-0.5 text-[11px] font-medium text-slate-700 dark:border-ws-border dark:bg-ws-surface dark:text-slate-200">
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

                                <div class="flex items-center justify-between gap-2 border-t border-slate-200/70 pt-3 dark:border-ws-border">
                                    <span class="font-mono text-[11px] tabular-nums text-slate-600 dark:text-slate-400">
                                        {{ $ticket->updated_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                    </span>
                                    <a
                                        href="{{ route('it-head.monitoring.show', $ticket) }}"
                                        class="btn-interactive inline-flex min-h-[38px] items-center rounded-lg bg-mnc-navy/10 px-3 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-mnc-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400/15 dark:text-sky-300 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                                    >
                                        Detail Tugas
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                <div aria-hidden="true" class="mt-5 h-1 w-full rounded-full bg-slate-100 dark:bg-ws-border"></div>
            </section>

            {{-- Band 4: 2-Column Progress & History Tugas Cards --}}
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                {{-- Left Card (Violet Accent): Distribusi Status Ticket --}}
                <section
                    aria-labelledby="ithead-distribution-heading"
                    class="flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
                >
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h2 id="ithead-distribution-heading" class="text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                                    Distribusi Status Ticket
                                </h2>
                                <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                                    Persentase penyelesaian tugas dan sebaran antrean persetujuan IT.
                                </p>
                            </div>

                            <div class="shrink-0 rounded-xl border border-violet-200 bg-violet-50 px-3.5 py-2 text-center text-violet-700 dark:border-violet-800 dark:bg-violet-950/60 dark:text-violet-300">
                                <p class="text-[11px] font-medium">Selesai</p>
                                <p class="font-mono text-lg font-semibold leading-tight tabular-nums">{{ $itCompletionRate }}%</p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="flex items-center justify-between text-xs font-medium text-slate-700 dark:text-slate-300">
                                <span>Progres Pengerjaan</span>
                                <span class="font-mono tabular-nums">{{ $itCompletionRate }}%</span>
                            </div>
                            <div
                                role="progressbar"
                                aria-label="Persentase penyelesaian ticket IT"
                                aria-valuenow="{{ $itCompletionRate }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-ws-canvas"
                            >
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-500"
                                    style="width: {{ $itCompletionRate }}%;"
                                ></div>
                            </div>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">
                                {{ $itPending }} menunggu IT · {{ $itPendingKsr }} review Kepala KSR · {{ $itInProgress }} proses · {{ $itCompleted }} selesai.
                            </p>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-4">
                            <a href="{{ route('it-head.tickets.index', ['filter' => 'belum_disetujui']) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-center hover:border-violet-300 dark:border-ws-border dark:bg-ws-canvas">
                                <span class="block font-mono text-sm font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $itPending }}</span>
                                <span class="text-[11px] text-slate-600 dark:text-slate-400">Menunggu IT</span>
                            </a>
                            <a href="{{ route('it-head.tickets.index', ['filter' => 'disetujui']) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-center hover:border-violet-300 dark:border-ws-border dark:bg-ws-canvas">
                                <span class="block font-mono text-sm font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $itPendingKsr }}</span>
                                <span class="text-[11px] text-slate-600 dark:text-slate-400">Review KSR</span>
                            </a>
                            <a href="{{ route('it-head.monitoring.index', ['label' => 'sedang_dikerjakan']) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-center hover:border-violet-300 dark:border-ws-border dark:bg-ws-canvas">
                                <span class="block font-mono text-sm font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $itInProgress }}</span>
                                <span class="text-[11px] text-slate-600 dark:text-slate-400">Proses</span>
                            </a>
                            <a href="{{ route('it-head.monitoring.index', ['label' => 'sudah_dikerjakan']) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-center hover:border-violet-300 dark:border-ws-border dark:bg-ws-canvas">
                                <span class="block font-mono text-sm font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $itCompleted }}</span>
                                <span class="text-[11px] text-slate-600 dark:text-slate-400">Selesai</span>
                            </a>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <a
                                href="{{ route('it-head.approvals.index') }}"
                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-violet-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-700 dark:bg-violet-500 dark:text-slate-950 dark:hover:bg-violet-400"
                            >
                                Tinjau Permintaan
                            </a>
                            <a
                                href="{{ route('it-head.tickets.index') }}"
                                class="text-xs font-medium text-slate-700 hover:text-mnc-blue hover:underline dark:text-slate-300 dark:hover:text-sky-300"
                            >
                                Buka Manajemen Ticket
                            </a>
                        </div>
                        <div aria-hidden="true" class="mt-4 h-1 w-full rounded-full bg-gradient-to-r from-violet-500 to-fuchsia-500"></div>
                    </div>
                </section>

                {{-- Right Card (Orange Accent): History Tugas --}}
                <section
                    aria-labelledby="ithead-history-tugas-heading"
                    class="flex flex-col justify-between rounded-2xl border border-orange-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-orange-900/60 dark:bg-ws-surface"
                >
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h2 id="ithead-history-tugas-heading" class="text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                                    History Tugas
                                </h2>
                                <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                                    Seluruh history tugas yang pernah dikerjakan dan selesai.
                                </p>
                            </div>

                            <div class="shrink-0 rounded-xl border border-orange-200 bg-orange-50 px-3.5 py-2 text-center text-orange-800 dark:border-orange-800 dark:bg-orange-950/60 dark:text-orange-300">
                                <p class="text-[11px] font-medium">Selesai</p>
                                <p class="font-mono text-lg font-semibold leading-tight tabular-nums">{{ ($itHeadHistoryTasks ?? collect())->count() }}</p>
                            </div>
                        </div>

                        @if (($itHeadHistoryTasks ?? collect())->isEmpty())
                            <div class="mt-5 rounded-xl border border-slate-200/80 bg-slate-50 p-5 text-center dark:border-ws-border dark:bg-ws-canvas/70">
                                <p class="text-xs font-medium text-slate-700 dark:text-slate-300">
                                    Belum ada history tugas yang selesai dikerjakan.
                                </p>
                            </div>
                        @else
                            <ul class="mt-4 divide-y divide-slate-100 dark:divide-ws-border">
                                @foreach ($itHeadHistoryTasks->take(4) as $task)
                                    <li class="flex items-center justify-between gap-3 py-2.5 first:pt-0">
                                        <div class="min-w-0">
                                            <span class="font-mono text-xs font-semibold text-mnc-navy dark:text-sky-300">{{ $task->ticket_code }}</span>
                                            <p class="truncate text-sm font-medium text-slate-900 dark:text-slate-100">{{ $task->title }}</p>
                                            <p class="font-mono text-[11px] tabular-nums text-slate-600 dark:text-slate-400">
                                                Selesai {{ $task->completed_at?->locale('id')->translatedFormat('d M Y, H:i') ?? 'Tidak tercatat' }}
                                            </p>
                                        </div>
                                        <a
                                            href="{{ route('it-head.monitoring.show', $task) }}"
                                            class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-slate-100 dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover"
                                        >
                                            Detail Tugas
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="mt-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <a
                                href="{{ route('it-head.monitoring.index', ['label' => 'sudah_dikerjakan']) }}"
                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-orange-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-700 dark:bg-orange-400 dark:text-slate-950 dark:hover:bg-orange-300"
                            >
                                Lihat Monitoring Tugas
                            </a>
                            <span class="text-xs text-slate-600 dark:text-slate-400">
                                Rincian tugas selesai
                            </span>
                        </div>
                        <div aria-hidden="true" class="mt-4 h-1 w-full rounded-full bg-gradient-to-r from-orange-500 to-amber-500"></div>
                    </div>
                </section>
            </div>

            {{-- Band 5: Full-Width Clean List Card (Notifikasi) --}}
            <section
                aria-labelledby="ithead-notifikasi-heading"
                class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm sm:p-6 dark:border-ws-border dark:bg-ws-surface"
            >
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4 dark:border-ws-border">
                    <div>
                        <h2 id="ithead-notifikasi-heading" class="text-base font-semibold text-slate-900 sm:text-lg dark:text-slate-100">
                            Notifikasi
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-600 sm:text-sm dark:text-slate-400">
                            Detail notifikasi beserta opsi hapus notifikasi.
                        </p>
                    </div>
                    <a
                        href="{{ route('it-head.notifications.index') }}"
                        class="inline-flex min-h-[40px] items-center text-xs font-semibold text-mnc-navy hover:text-mnc-blue hover:underline dark:text-sky-300"
                    >
                        Lihat semua &rarr;
                    </a>
                </div>

                @if (($itHeadNotifications ?? collect())->isEmpty())
                    <div class="mt-4 rounded-xl border border-slate-200/80 bg-slate-50 p-6 text-center dark:border-ws-border dark:bg-ws-canvas/70">
                        <p class="text-xs font-medium text-slate-700 dark:text-slate-300">
                            Belum ada notifikasi yang tersedia.
                        </p>
                    </div>
                @else
                    <ul class="divide-y divide-slate-100 dark:divide-ws-border">
                        @foreach ($itHeadNotifications as $notification)
                            @php
                                $isUnread = in_array((int) $notification->id, $unreadNotificationIds ?? [], true);
                            @endphp
                            <li class="flex flex-col gap-3 py-4 lg:flex-row lg:items-center lg:justify-between">
                                <div class="min-w-0 flex-1 space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-xs font-semibold text-mnc-navy dark:text-sky-300">
                                            {{ $notification->ticket?->ticket_code ?? 'Notifikasi Sistem' }}
                                        </span>
                                        @if ($isUnread)
                                            <span class="inline-flex items-center rounded-full bg-rose-700 px-2 py-0.5 text-[10px] font-semibold text-white dark:bg-rose-500 dark:text-slate-950">
                                                Baru
                                            </span>
                                        @endif
                                        <span class="font-mono text-[11px] tabular-nums text-slate-600 dark:text-slate-400">
                                            {{ $notification->sent_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                        </span>
                                    </div>
                                    <p class="break-words text-sm text-slate-800 dark:text-slate-200">
                                        {{ $notification->message }}
                                    </p>
                                    <p class="text-xs text-slate-600 dark:text-slate-400">
                                        Pengirim: {{ $notification->sender?->name ?? 'Administrator' }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    <a
                                        href="{{ route('it-head.notifications.show', $notification) }}"
                                        class="btn-interactive inline-flex min-h-[40px] items-center justify-center rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover"
                                    >
                                        Detail Notifikasi
                                    </a>

                                    <button
                                        type="button"
                                        x-data=""
                                        x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-dash-notif-{{ $notification->id }}')"
                                        class="btn-interactive inline-flex min-h-[40px] items-center justify-center rounded-xl bg-rose-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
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
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Band 6: 3-Column Quick Action Cards --}}
            <nav aria-label="Akses Cepat Kepala Staff IT" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <x-sia-quick-card
                    label="Persetujuan Permintaan"
                    subtitle="Tinjau dan setujui ticket masuk"
                    :href="route('it-head.approvals.index')"
                    accent="violet"
                    icon="approval"
                />
                <x-sia-quick-card
                    label="Monitoring Ticket"
                    subtitle="Pantau progres tugas disetujui"
                    :href="route('it-head.monitoring.index')"
                    accent="orange"
                    icon="monitor"
                />
                <x-sia-quick-card
                    label="Pembuatan Ticket"
                    subtitle="Ajukan ticket langsung ke Kepala KSR"
                    :href="route('it-head.tickets.create')"
                    accent="teal"
                    icon="plus"
                />
            </nav>
        </div>
    @else
        <div class="space-y-6">
            <x-sia-dashboard-header
                title="Dashboard Portal ERP"
                :subtitle="$currentUser->name.' · '.$roleLabel"
                :period-title="$currentYear"
                :period-subtitle="$todayLabel"
            />
            <section class="rounded-2xl border border-slate-200/90 bg-white p-6 text-center shadow-sm dark:border-ws-border dark:bg-ws-surface">
                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                    Akun Anda telah terautentikasi di Portal ERP Internal MNC University.
                </p>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                    Silakan pilih menu navigasi di sidebar untuk mengakses fitur sesuai role akun Anda.
                </p>
            </section>
        </div>
    @endif
</x-app-layout>
