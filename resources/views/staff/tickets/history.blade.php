@php
    $trackerMeta = $tickets->map(function (\App\Models\Ticket $ticket): array {
        $stage = $ticket->workflowStage();

        return [
            'id' => (int) $ticket->id,
            'filter_group' => $stage['filterGroup'],
            'search' => mb_strtolower(trim(
                $ticket->ticket_code.' '.
                $ticket->title.' '.
                ($ticket->service_category ?? '').' '.
                ($ticket->resolvedApplicationName() ?? '').' '.
                $ticket->workStatusLabel().' '.
                ($ticket->progress_note ?? '').' '.
                ($ticket->completion_comment ?? '')
            )),
        ];
    })->values()->all();
@endphp

<x-app-layout title="History Ticket">
    <x-slot name="header">
        <x-page-banner
            title="History & Ticket Tracker"
            subtitle="Riwayat permanen seluruh ticket yang pernah Anda buat sekaligus pelacak progres dari tahap pengajuan hingga selesai."
            badge="Karyawan / Staff"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('staff.tickets.create') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center gap-1.5 rounded-xl bg-amber-500 px-3.5 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                >
                    <span aria-hidden="true">+</span>
                    <span>Buat Ticket Baru</span>
                </a>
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

    @if ($errors->has('completion_comment'))
        <div
            role="alert"
            class="mb-5 rounded-xl border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ $errors->first('completion_comment') }}
        </div>
    @endif

    <div
        x-data="{
            items: @js($trackerMeta),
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
        class="space-y-5"
    >
        {{-- Interactive Status Filter Summary Strip --}}
        <section aria-label="Ringkasan Pelacakan Ticket" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ([
                    ['key' => 'all', 'label' => 'Semua Ticket', 'count' => $counts['all'] ?? 0, 'dot' => 'bg-mnc-blue dark:bg-sky-400'],
                    ['key' => 'pending', 'label' => 'Menunggu Approval', 'count' => $counts['pending'] ?? 0, 'dot' => 'bg-sky-500'],
                    ['key' => 'in_progress', 'label' => 'Sedang Dikerjakan', 'count' => $counts['in_progress'] ?? 0, 'dot' => 'bg-amber-500'],
                    ['key' => 'completed', 'label' => 'Selesai', 'count' => $counts['completed'] ?? 0, 'dot' => 'bg-emerald-500'],
                    ['key' => 'rejected', 'label' => 'Ditolak', 'count' => $counts['rejected'] ?? 0, 'dot' => 'bg-rose-500'],
                ] as $tile)
                    <button
                        type="button"
                        x-on:click="statusFilter = '{{ $tile['key'] }}'"
                        x-bind:aria-pressed="(statusFilter === '{{ $tile['key'] }}').toString()"
                        x-bind:class="statusFilter === '{{ $tile['key'] }}'
                            ? 'border-mnc-navy bg-mnc-navy text-white dark:border-mnc-blue dark:bg-mnc-blue'
                            : 'border-ws-light-border bg-ws-light-canvas/60 text-slate-900 hover:border-mnc-blue hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-canvas/60 dark:text-slate-100 dark:hover:border-sky-400 dark:hover:bg-ws-hover'"
                        class="btn-interactive rounded-xl border p-3.5 text-left transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-2xl font-semibold tabular-nums">{{ $tile['count'] }}</span>
                            <span
                                aria-hidden="true"
                                class="h-2.5 w-2.5 rounded-full"
                                x-bind:class="statusFilter === '{{ $tile['key'] }}' ? 'bg-amber-400' : '{{ $tile['dot'] }}'"
                            ></span>
                        </div>
                        <p class="mt-1.5 text-xs font-semibold">{{ $tile['label'] }}</p>
                    </button>
                @endforeach
            </div>
        </section>

        {{-- Contrasting Framed Panel: Permanent History & Live Ticket Tracker --}}
        <section
            aria-labelledby="history-pribadi-heading"
            class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
        >
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2.5">
                    <h2 id="history-pribadi-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                        Seluruh Ticket yang Pernah Anda Buat
                    </h2>
                    <span
                        class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300"
                        x-text="visibleCount"
                    >
                        {{ $tickets->count() }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-1 rounded-xl bg-ws-surface p-1 dark:bg-ws-canvas" role="tablist" aria-label="Filter status history dan tracker ticket">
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
                <label for="staff-tracker-search" class="sr-only">Cari history dan tracker ticket</label>
                <div class="relative">
                    <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500 dark:text-slate-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                        </svg>
                    </span>
                    <input
                        id="staff-tracker-search"
                        type="search"
                        x-model="searchQuery"
                        autocomplete="off"
                        placeholder="Cari kode ticket, subjek, kategori, aplikasi, atau catatan progres..."
                        class="h-10 w-full rounded-xl border border-[#C9DAF5] bg-white pl-9 pr-3 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:outline-none focus:ring-1 focus:ring-mnc-blue dark:border-[#243B64] dark:bg-[#0B1325] dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    />
                </div>
            </div>

            @if ($tickets->isEmpty())
                <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Anda belum memiliki riwayat ticket.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Seluruh ticket yang Anda ajukan akan tersimpan permanen di sini lengkap dengan pelacakan status pengerjaannya.
                    </p>
                    <a
                        href="{{ route('staff.tickets.create') }}"
                        class="btn-interactive mt-4 inline-flex min-h-[38px] items-center justify-center gap-1.5 rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400"
                    >
                        <span aria-hidden="true">+</span>
                        <span>Buat Ticket Baru</span>
                    </a>
                </div>
            @else
                <div
                    x-show="visibleCount === 0"
                    x-cloak
                    class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]"
                >
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Tidak ada ticket yang sesuai dengan filter atau pencarian saat ini.
                    </p>
                    <button
                        type="button"
                        x-on:click="resetFilters()"
                        class="btn-interactive mt-3 inline-flex min-h-[38px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-surface dark:text-sky-300"
                    >
                        Reset Filter
                    </button>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($tickets as $ticket)
                        @php
                            $stage = $ticket->workflowStage();
                            $isRejected = $stage['filterGroup'] === 'rejected';
                            $currentStepNum = match ($ticket->status) {
                                \App\Models\Ticket::STATUS_PENDING_APPROVAL => 1,
                                \App\Models\Ticket::STATUS_PENDING_KSR, \App\Models\Ticket::STATUS_BELUM_DIKERJAKAN => 2,
                                \App\Models\Ticket::STATUS_IN_PROGRESS => 3,
                                \App\Models\Ticket::STATUS_SELESAI => 4,
                                default => 0,
                            };
                        @endphp
                        <article
                            x-show="matches({{ (int) $ticket->id }})"
                            class="flex flex-col justify-between gap-3.5 rounded-xl border border-[#D6E2F5] bg-white p-4 transition-colors hover:border-mnc-blue dark:border-[#22365A] dark:bg-[#0B1325] dark:hover:border-sky-400"
                        >
                            <div class="space-y-3">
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
                                        class="break-words text-sm font-semibold text-slate-900 hover:text-mnc-blue hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-slate-100 dark:hover:text-sky-300"
                                    >
                                        {{ $ticket->title }}
                                    </a>

                                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                        {{ $ticket->service_category ?: 'Umum' }}
                                        @if ($ticket->resolvedApplicationName())
                                            · {{ $ticket->resolvedApplicationName() }}
                                        @endif
                                        @if ($ticket->estimated_duration)
                                            · Estimasi: {{ $ticket->estimated_duration }}
                                        @endif
                                    </p>
                                </div>

                                {{-- Visual 4-Step Ticket Tracker --}}
                                <div class="rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-3 dark:border-ws-border dark:bg-ws-surface/70">
                                    <div class="mb-2 flex items-center justify-between text-[11px]">
                                        <span class="font-semibold text-mnc-navy dark:text-sky-300">
                                            Pelacakan Alur ({{ $stage['step'] }})
                                        </span>
                                        <span class="font-mono font-semibold tabular-nums text-slate-600 dark:text-slate-300">
                                            {{ $stage['percent'] }}%
                                        </span>
                                    </div>

                                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                                        <div class="h-full rounded-full {{ $stage['barClass'] }}" style="width: {{ $stage['percent'] }}%;"></div>
                                    </div>

                                    @if (! $isRejected)
                                        <ol class="mt-2.5 grid grid-cols-4 gap-1 text-center text-[10px]">
                                            @foreach ([
                                                1 => 'Ajuan IT',
                                                2 => 'Review KSR',
                                                3 => 'Proses',
                                                4 => 'Selesai',
                                            ] as $stepIndex => $stepLabel)
                                                @php
                                                    $isReached = $currentStepNum >= $stepIndex;
                                                @endphp
                                                <li class="truncate rounded-md px-1 py-0.5 font-medium {{ $isReached ? 'bg-mnc-navy/10 text-mnc-navy dark:bg-sky-400/15 dark:text-sky-300' : 'text-slate-400 dark:text-slate-500' }}">
                                                    {{ $stepIndex }}. {{ $stepLabel }}
                                                </li>
                                            @endforeach
                                        </ol>
                                    @else
                                        <p class="mt-2 text-[11px] font-medium text-rose-800 dark:text-rose-300">
                                            Alasan penolakan: {{ $ticket->rejection_reason ?: $ticket->workStatusLabel() }}
                                        </p>
                                    @endif

                                    @if ($ticket->completion_comment)
                                        <p class="mt-2 text-xs text-emerald-900 dark:text-emerald-300">
                                            <span class="font-semibold">Komentar selesai:</span> {{ $ticket->completion_comment }}
                                        </p>
                                    @elseif ($ticket->progress_note && ! $isRejected)
                                        <p class="mt-2 text-xs text-slate-700 dark:text-slate-300">
                                            <span class="font-semibold">{{ $ticket->isPendingApproval() || $ticket->isApprovedByItHead() ? 'Status:' : 'Progres:' }}</span>
                                            {{ $ticket->progress_note }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-ws-light-border pt-3 dark:border-ws-border">
                                <span class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                    {{ $ticket->completed_at ? 'Selesai '.$ticket->completed_at->locale('id')->translatedFormat('d M Y, H:i') : 'Dibuat '.$ticket->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                </span>

                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($ticket->isInProgress())
                                        <x-complete-ticket-modal
                                            :ticket="$ticket"
                                            :action="route('staff.tickets.complete', $ticket)"
                                            :modal-name="'confirm-complete-staff-history-'.$ticket->id"
                                            redirect-to="history"
                                            trigger-class="btn-interactive inline-flex min-h-[34px] items-center justify-center rounded-lg bg-emerald-700 px-3 py-1 text-xs font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400"
                                        />
                                    @endif

                                    <a
                                        href="{{ route('staff.tickets.show', $ticket) }}"
                                        class="btn-interactive inline-flex min-h-[34px] items-center gap-1 rounded-lg bg-mnc-navy/10 px-3 py-1 text-xs font-semibold text-mnc-navy hover:bg-mnc-navy hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-sky-400/15 dark:text-sky-300 dark:hover:bg-sky-400 dark:hover:text-slate-950"
                                    >
                                        <span>Lihat Detail</span>
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
