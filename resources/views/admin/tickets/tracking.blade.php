@php
    $trackingMeta = $tickets->map(function (\App\Models\Ticket $ticket): array {
        $stage = $ticket->workflowStage();

        return [
            'id' => (int) $ticket->id,
            'filter_group' => $stage['filterGroup'],
            'search' => mb_strtolower(trim($ticket->ticket_code.' '.$ticket->title.' '.($ticket->user?->name ?? '').' '.($ticket->resolvedApplicationName() ?? '').' '.$ticket->workStatusLabel())),
        ];
    })->values()->all();
@endphp

<x-app-layout title="Ticket Tracking">
    <x-slot name="header">
        <x-page-banner
            title="Ticket Tracking"
            subtitle="Pantau semua progres ticket yang ada, perbarui progres pengerjaan, atau ubah status ticket yang sudah selesai."
            badge="Administrator"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    â† Kembali ke Dashboard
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

    @if ($errors->any())
        <div
            role="alert"
            class="mb-5 rounded-xl border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ $errors->first() }}
        </div>
    @endif

    <section
        x-data="{
            items: @js($trackingMeta),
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
        aria-labelledby="daftar-progres-tiket-heading"
        class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
    >
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2.5">
                <h2 id="daftar-progres-tiket-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                    Daftar Progres Ticket
                </h2>
                <span
                    class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300"
                    x-text="visibleCount"
                >
                    {{ $tickets->count() }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-1 rounded-xl bg-ws-surface p-1 dark:bg-ws-canvas" role="tablist" aria-label="Filter status ticket tracking">
                @foreach ([
                    ['key' => 'all', 'label' => 'Semua'],
                    ['key' => 'pending', 'label' => 'Menunggu'],
                    ['key' => 'in_progress', 'label' => 'In Progress'],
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
            <label for="tracking-search" class="sr-only">Cari ticket tracking</label>
            <div class="relative">
                <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500 dark:text-slate-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                    </svg>
                </span>
                <input
                    id="tracking-search"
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
                    Belum ada ticket yang tercatat di sistem.
                </p>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                    Progres ticket yang masuk akan muncul pada daftar ini secara otomatis.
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

            <div class="mt-4 space-y-4">
                @foreach ($tickets as $ticket)
                    @php
                        $stage = $ticket->workflowStage();
                    @endphp
                    <article
                        x-show="matches({{ (int) $ticket->id }})"
                        class="rounded-xl border border-[#D6E2F5] bg-white p-5 dark:border-[#22365A] dark:bg-[#0B1325]"
                    >
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                        {{ $ticket->ticket_code }}
                                    </span>
                                    @if ($ticket->isInProgress())
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-600/40 bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-900 dark:border-amber-500/50 dark:bg-amber-950/60 dark:text-amber-200">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            <span>Status: In Progress</span>
                                        </span>
                                    @elseif ($ticket->isCompleted())
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-600/40 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-900 dark:border-emerald-500/50 dark:bg-emerald-950/60 dark:text-emerald-200">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Status: Selesai</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $ticket->workStatusBadgeClass() }}">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full {{ $stage['dotClass'] }}"></span>
                                            <span>{{ $ticket->workStatusLabel() }}</span>
                                        </span>
                                    @endif
                                </div>

                                <h3 class="break-words text-base font-semibold text-slate-900 dark:text-slate-100">
                                    {{ $ticket->title }}
                                </h3>

                                <p class="text-xs text-slate-600 dark:text-slate-400">
                                    Pembuat: {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                                    @if ($ticket->service_category)
                                        Â· Kategori: {{ $ticket->service_category }}
                                    @endif
                                    @if ($ticket->resolvedApplicationName())
                                        Â· Aplikasi: {{ $ticket->resolvedApplicationName() }}
                                    @endif
                                    Â· Dibuat {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                </p>

                                @if ($ticket->progress_note)
                                    <p class="pt-1 text-xs leading-relaxed text-slate-700 dark:text-slate-300">
                                        <span class="font-semibold">{{ $ticket->isPendingApproval() || $ticket->isApprovedByItHead() ? 'Status pengajuan:' : 'Progres saat ini:' }}</span>
                                        {{ $ticket->progress_note }}
                                    </p>
                                @endif

                                @if (filled($ticket->it_head_approval_comment) || filled($ticket->dewan_approval_comment))
                                    <div class="pt-2">
                                        <x-ticket-approval-comments :ticket="$ticket" />
                                    </div>
                                @endif

                                <div class="max-w-md pt-1">
                                    <div class="mb-1 flex items-center justify-between text-[11px]">
                                        <span class="font-medium text-slate-600 dark:text-slate-400">{{ $stage['step'] }}</span>
                                        <span class="font-mono tabular-nums text-slate-600 dark:text-slate-400">{{ $stage['percent'] }}%</span>
                                    </div>
                                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                                        <div class="h-full rounded-full {{ $stage['barClass'] }}" style="width: {{ $stage['percent'] }}%;"></div>
                                    </div>
                                </div>
                            </div>

                            @if ($ticket->isCompleted())
                                <a
                                    href="{{ route('admin.tickets.show', $ticket) }}"
                                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl bg-mnc-navy px-4 py-2 text-xs font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-mnc-blue dark:hover:bg-blue-600"
                                >
                                    Lihat Detail Ticket
                                </a>
                            @endif
                        </div>

                        @if ($ticket->isInProgress())
                            <div class="mt-4 grid grid-cols-1 gap-4 border-t border-ws-light-border pt-4 lg:grid-cols-12 dark:border-ws-border">
                                <form
                                    method="POST"
                                    action="{{ route('admin.tickets.progress', $ticket) }}"
                                    class="space-y-3 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 lg:col-span-8 dark:border-ws-border dark:bg-ws-surface"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <div>
                                        <label
                                            for="progress_note_{{ $ticket->id }}"
                                            class="block text-xs font-semibold text-slate-800 dark:text-slate-200"
                                        >
                                            Update Progress (Status tetap In Progress)
                                        </label>
                                        <textarea
                                            id="progress_note_{{ $ticket->id }}"
                                            name="progress_note"
                                            rows="2"
                                            required
                                            placeholder="Tuliskan catatan progres pengerjaan ticket..."
                                            class="mt-1.5 block w-full rounded-xl border border-[#758AA9] bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                                        >{{ old('progress_note', $ticket->progress_note) }}</textarea>
                                    </div>

                                    <button
                                        type="submit"
                                        class="btn-interactive inline-flex min-h-[40px] items-center justify-center rounded-xl bg-mnc-navy px-4 py-2 text-xs font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-mnc-blue dark:hover:bg-blue-600"
                                    >
                                        Update Progress
                                    </button>
                                </form>

                                <div class="flex flex-col justify-between rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 lg:col-span-4 dark:border-ws-border dark:bg-ws-surface">
                                    <div>
                                        <p class="text-xs font-semibold text-slate-900 dark:text-slate-100">
                                            Sudah selesai?
                                        </p>
                                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                            Ubah status menjadi Selesai untuk menampilkan detail ticket.
                                        </p>
                                    </div>

                                    <div class="mt-3">
                                        <x-complete-ticket-modal
                                            :ticket="$ticket"
                                            :action="route('admin.tickets.complete', $ticket)"
                                            :modal-name="'confirm-complete-admin-ticket-'.$ticket->id"
                                            trigger-label="Ubah Status ke Selesai"
                                            trigger-class="btn-interactive inline-flex min-h-[40px] w-full items-center justify-center rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400"
                                        />
                                    </div>
                                </div>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
