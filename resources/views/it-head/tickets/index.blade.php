<x-app-layout title="Manajemen Ticket">
    <x-slot name="header">
        <x-page-banner
            title="Manajemen Ticket"
            subtitle="Pilih kategori ticket untuk memproses permintaan persetujuan, melihat ticket yang diteruskan ke persetujuan Kepala KSR, atau melihat ticket yang ditolak."
            badge="Kepala Staff IT"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('it-head.approvals.index') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                >
                    Tinjau Permintaan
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

    @if ($errors->any())
        <div
            role="alert"
            class="mb-5 rounded-xl border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ $errors->first() }}
        </div>
    @endif

    <div class="space-y-5">
        {{-- Pilih kategori ticket (3 Bento KPI filter tiles) --}}
        <section aria-labelledby="pilih-tiket-heading" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
            <h2 id="pilih-tiket-heading" class="text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                Pilih Kategori Ticket
            </h2>

            <div class="mt-3.5 grid grid-cols-1 gap-3 md:grid-cols-3">
                <a
                    href="{{ route('it-head.tickets.index', ['filter' => 'belum_disetujui']) }}"
                    @if ($selectedTab === 'belum_disetujui') aria-current="page" @endif
                    class="btn-interactive rounded-xl border p-4 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400 {{ $selectedTab === 'belum_disetujui' ? 'border-mnc-navy bg-mnc-navy text-white dark:border-mnc-blue dark:bg-mnc-blue' : 'border-ws-light-border bg-ws-light-canvas/60 text-slate-900 hover:border-mnc-blue hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-canvas/60 dark:text-slate-100 dark:hover:border-sky-400 dark:hover:bg-ws-hover' }}"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-2xl font-semibold tabular-nums">{{ $counts['belum_disetujui'] }}</span>
                        <span aria-hidden="true" class="h-2.5 w-2.5 rounded-full {{ $selectedTab === 'belum_disetujui' ? 'bg-amber-400' : 'bg-amber-500' }}"></span>
                    </div>
                    <p class="mt-1.5 text-sm font-semibold">Belum Disetujui ({{ $counts['belum_disetujui'] }})</p>
                    <p class="mt-0.5 text-xs {{ $selectedTab === 'belum_disetujui' ? 'text-sky-200 dark:text-blue-100' : 'text-slate-600 dark:text-slate-400' }}">Menunggu proses persetujuan</p>
                </a>

                <a
                    href="{{ route('it-head.tickets.index', ['filter' => 'disetujui']) }}"
                    @if ($selectedTab === 'disetujui') aria-current="page" @endif
                    class="btn-interactive rounded-xl border p-4 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400 {{ $selectedTab === 'disetujui' ? 'border-mnc-navy bg-mnc-navy text-white dark:border-mnc-blue dark:bg-mnc-blue' : 'border-ws-light-border bg-ws-light-canvas/60 text-slate-900 hover:border-mnc-blue hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-canvas/60 dark:text-slate-100 dark:hover:border-sky-400 dark:hover:bg-ws-hover' }}"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-2xl font-semibold tabular-nums">{{ $counts['disetujui'] }}</span>
                        <span aria-hidden="true" class="h-2.5 w-2.5 rounded-full {{ $selectedTab === 'disetujui' ? 'bg-amber-400' : 'bg-emerald-500' }}"></span>
                    </div>
                    <p class="mt-1.5 text-sm font-semibold">Sudah Disetujui Kepala Staff IT ({{ $counts['disetujui'] }})</p>
                    <p class="mt-0.5 text-xs {{ $selectedTab === 'disetujui' ? 'text-sky-200 dark:text-blue-100' : 'text-slate-600 dark:text-slate-400' }}">Ticket diteruskan ke persetujuan Kepala KSR</p>
                </a>

                <a
                    href="{{ route('it-head.tickets.index', ['filter' => 'direject']) }}"
                    @if ($selectedTab === 'direject') aria-current="page" @endif
                    class="btn-interactive rounded-xl border p-4 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400 {{ $selectedTab === 'direject' ? 'border-mnc-navy bg-mnc-navy text-white dark:border-mnc-blue dark:bg-mnc-blue' : 'border-ws-light-border bg-ws-light-canvas/60 text-slate-900 hover:border-mnc-blue hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-canvas/60 dark:text-slate-100 dark:hover:border-sky-400 dark:hover:bg-ws-hover' }}"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-2xl font-semibold tabular-nums">{{ $counts['direject'] }}</span>
                        <span aria-hidden="true" class="h-2.5 w-2.5 rounded-full {{ $selectedTab === 'direject' ? 'bg-amber-400' : 'bg-rose-500' }}"></span>
                    </div>
                    <p class="mt-1.5 text-sm font-semibold">Tidak Disetujui Kepala Staff IT ({{ $counts['direject'] }})</p>
                    <p class="mt-0.5 text-xs {{ $selectedTab === 'direject' ? 'text-sky-200 dark:text-blue-100' : 'text-slate-600 dark:text-slate-400' }}">Ticket ditolak oleh Kepala Staff IT</p>
                </a>
            </div>
        </section>

        {{-- Contrasting Framed Panel for Ticket List --}}
        <section
            aria-labelledby="daftar-tiket-ithead-heading"
            class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
        >
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <h2 id="daftar-tiket-ithead-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                        @if ($selectedTab === 'disetujui')
                            Ticket Diteruskan ke Persetujuan Kepala KSR
                        @elseif ($selectedTab === 'direject')
                            Ticket Ditolak oleh Kepala Staff IT
                        @else
                            Proses Permintaan Persetujuan
                        @endif
                    </h2>
                    <span class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300">
                        {{ $tickets->count() }}
                    </span>
                </div>
            </div>

            @if ($tickets->isEmpty())
                <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Belum ada ticket pada kategori ini.
                    </p>
                </div>
            @else
                <div class="mt-4 space-y-4">
                    @foreach ($tickets as $ticket)
                        <article class="rounded-xl border border-[#D6E2F5] bg-white p-5 dark:border-[#22365A] dark:bg-[#0B1325]">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0 space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                            {{ $ticket->ticket_code }}
                                        </span>
                                        @if ($ticket->isApprovedByItHead())
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-600/40 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-900 dark:border-emerald-500/50 dark:bg-emerald-950/60 dark:text-emerald-200">
                                                <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                <span>Diteruskan ke Persetujuan Kepala KSR</span>
                                            </span>
                                        @elseif ($ticket->isRejectedByItHead())
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-600/40 bg-rose-50 px-2.5 py-0.5 text-[11px] font-semibold text-rose-900 dark:border-rose-500/50 dark:bg-rose-950/60 dark:text-rose-200">
                                                <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                                <span>Ditolak Kepala Staff IT</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-600/40 bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-900 dark:border-amber-500/50 dark:bg-amber-950/60 dark:text-amber-200">
                                                <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                <span>Belum Disetujui</span>
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="break-words text-base font-semibold text-slate-900 dark:text-slate-100">
                                        {{ $ticket->title }}
                                    </h3>

                                    <p class="text-xs text-slate-600 dark:text-slate-400">
                                        Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                                        @if ($ticket->service_category)
                                            · Kategori: {{ $ticket->service_category }}
                                        @endif
                                        @if ($ticket->resolvedApplicationName())
                                            · Aplikasi: {{ $ticket->resolvedApplicationName() }}
                                        @endif
                                        @if ($ticket->estimated_duration)
                                            · Estimasi: {{ $ticket->estimated_duration }}
                                        @endif
                                        @if ($ticket->urgencyLabel())
                                            · Urgensi: {{ $ticket->urgencyLabel() }}
                                        @endif
                                        @if ($ticket->complexityLabel())
                                            · Complexity: {{ $ticket->complexityLabel() }}
                                        @endif
                                        · Diajukan {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                    </p>

                                    <p class="text-xs text-slate-700 dark:text-slate-300">
                                        <span class="font-semibold">{{ $ticket->isPendingApproval() || $ticket->isApprovedByItHead() ? 'Status pengajuan:' : 'Status pengerjaan:' }}</span>
                                        {{ $ticket->progress_note ?: $ticket->workStatusLabel() }}
                                    </p>

                                    @if ($ticket->description)
                                        <p class="pt-1 text-sm leading-relaxed text-slate-700 dark:text-slate-200">
                                            {{ $ticket->description }}
                                        </p>
                                    @endif

                                    @if ($ticket->isRejectedByItHead() && $ticket->rejection_reason)
                                        <p class="pt-1 text-xs font-medium text-rose-800 dark:text-rose-300">
                                            Alasan penolakan: {{ $ticket->rejection_reason }}
                                        </p>
                                    @endif
                                </div>

                                @if ($ticket->isRejectedByItHead())
                                    <a
                                        href="{{ route('it-head.tickets.rejected', $ticket) }}"
                                        class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl bg-mnc-navy px-4 py-2 text-xs font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-mnc-blue dark:hover:bg-blue-600"
                                    >
                                        Lihat Detail Penolakan
                                    </a>
                                @endif
                            </div>

                            @if ($ticket->isPendingApproval())
                                <x-it-head-approval-forms
                                    :ticket="$ticket"
                                    :approve-action="route('it-head.tickets.approve', $ticket)"
                                    :reject-action="route('it-head.tickets.reject', $ticket)"
                                    id-prefix="manage"
                                />
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
