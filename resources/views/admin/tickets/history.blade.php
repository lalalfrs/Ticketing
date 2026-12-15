@php
    $historyMeta = $tickets->map(function (\App\Models\Ticket $ticket): array {
        $stage = $ticket->workflowStage();

        return [
            'id' => (int) $ticket->id,
            'filter_group' => $stage['filterGroup'],
            'search' => mb_strtolower(trim($ticket->ticket_code.' '.$ticket->title.' '.($ticket->user?->name ?? '').' '.($ticket->resolvedApplicationName() ?? '').' '.$ticket->workStatusLabel())),
        ];
    })->values()->all();
@endphp

<x-app-layout title="History Ticket">
    <x-slot name="header">
        <x-page-banner
            title="History Ticket"
            subtitle="Menampilkan seluruh riwayat permanen ticket yang pernah dibuat pada sistem. Riwayat ticket bersifat arsip dan tidak dapat dihapus."
            badge="Administrator"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    ← Kembali ke Dashboard
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    @if (session('status'))
        <div
            role="status"
            aria-live="polite"
            class="mb-5 rounded-xl border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
        >
            {{ session('status') }}
        </div>
    @endif

    <section
        x-data="{
            items: @js($historyMeta),
            statusFilter: @js($initialStatus ?? 'all'),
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
        aria-labelledby="seluruh-history-heading"
        class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
    >
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2.5">
                <h2 id="seluruh-history-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                    Seluruh Ticket yang Pernah Dibuat
                </h2>
                <span
                    class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300"
                    x-text="visibleCount"
                >
                    {{ $tickets->count() }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-1 rounded-xl bg-ws-surface p-1 dark:bg-ws-canvas" role="tablist" aria-label="Filter status history ticket">
                @foreach ([
                    ['key' => 'all', 'label' => 'Semua'],
                    ['key' => 'pending', 'label' => 'Menunggu'],
                    ['key' => 'in_progress', 'label' => 'Proses'],
                    ['key' => 'completed', 'label' => 'Selesai'],
                    ['key' => 'rejected', 'label' => 'Ditolak'],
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
            <label for="admin-history-search" class="sr-only">Cari history ticket</label>
            <div class="relative">
                <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500 dark:text-slate-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                    </svg>
                </span>
                <input
                    id="admin-history-search"
                    type="search"
                    x-model="searchQuery"
                    autocomplete="off"
                    placeholder="Cari kode ticket, judul, pembuat, atau aplikasi..."
                    class="h-10 w-full rounded-xl border border-[#C9DAF5] bg-white pl-9 pr-3 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:outline-none focus:ring-1 focus:ring-mnc-blue dark:border-[#243B64] dark:bg-[#0B1325] dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                />
            </div>
        </div>

        @if ($tickets->isEmpty())
            <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                    Belum ada history ticket yang tersimpan.
                </p>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                    Seluruh ticket yang pernah dibuat akan ditampilkan di halaman ini.
                </p>
            </div>
        @else
            <div
                x-show="visibleCount === 0"
                x-cloak
                class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]"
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
                @foreach ($tickets as $ticket)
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
                                @if ($ticket->isCompleted())
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-600/40 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-900 dark:border-emerald-500/50 dark:bg-emerald-950/60 dark:text-emerald-200">
                                        <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Selesai</span>
                                    </span>
                                @elseif ($ticket->isInProgress())
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-600/40 bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-900 dark:border-amber-500/50 dark:bg-amber-950/60 dark:text-amber-200">
                                        <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        <span>In Progress</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $ticket->workStatusBadgeClass() }}">
                                        <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full {{ $stage['dotClass'] }}"></span>
                                        <span>{{ $ticket->workStatusLabel() }}</span>
                                    </span>
                                @endif
                            </div>

                            <div>
                                <h3 class="break-words text-sm font-semibold text-slate-900 dark:text-slate-100">
                                    {{ $ticket->title }}
                                </h3>
                                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                    Pembuat: {{ $ticket->user?->name ?? 'Tidak tercatat' }}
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

                        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-ws-light-border pt-3 dark:border-ws-border">
                            <span class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                {{ $ticket->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                            </span>

                            @if ($ticket->isCompleted())
                                <a
                                    href="{{ route('admin.tickets.show', $ticket) }}"
                                    class="btn-interactive inline-flex min-h-[34px] items-center gap-1 rounded-lg bg-mnc-navy/10 px-3 py-1 text-xs font-semibold text-mnc-navy hover:bg-mnc-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400/15 dark:text-sky-300 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                                >
                                    <span>Lihat Detail</span>
                                    <span aria-hidden="true">→</span>
                                </a>
                            @else
                                <a
                                    href="{{ route('admin.tickets.tracking', ['status' => $stage['filterGroup']]) }}"
                                    class="btn-interactive inline-flex min-h-[34px] items-center gap-1 rounded-lg bg-mnc-navy/10 px-3 py-1 text-xs font-semibold text-mnc-navy hover:bg-mnc-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400/15 dark:text-sky-300 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                                >
                                    <span>Buka di Tracking</span>
                                    <span aria-hidden="true">→</span>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
