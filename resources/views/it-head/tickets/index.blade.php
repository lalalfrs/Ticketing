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
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                >
                    Tinjau Permintaan
                </a>
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Kembali ke Dashboard
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    @if (session('status'))
        <div
            role="status"
            aria-live="polite"
            class="mb-6 rounded-md border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
        >
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div
            role="alert"
            class="mb-6 rounded-md border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ $errors->first() }}
        </div>
    @endif

    <div class="space-y-6">
        {{-- Pilih tiket: 3 branches from flowchart --}}
        <section aria-labelledby="pilih-tiket-heading" class="rounded-md border border-line bg-white p-5 md:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 id="pilih-tiket-heading" class="text-base font-semibold text-ink lg:text-lg dark:text-white">
                Pilih Kategori Ticket
            </h2>

            <div class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-3">
                <a
                    href="{{ route('it-head.tickets.index', ['filter' => 'belum_disetujui']) }}"
                    @if ($selectedTab === 'belum_disetujui') aria-current="page" @endif
                    class="btn-interactive flex min-h-[60px] flex-col justify-center rounded-md px-4 py-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedTab === 'belum_disetujui' ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800' : 'border border-slate-400 bg-subtle hover:border-primary dark:border-slate-600 dark:bg-slate-800/60 dark:hover:border-sky-400' }}"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Belum Disetujui ({{ $counts['belum_disetujui'] }})</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Menunggu proses persetujuan</span>
                </a>

                <a
                    href="{{ route('it-head.tickets.index', ['filter' => 'disetujui']) }}"
                    @if ($selectedTab === 'disetujui') aria-current="page" @endif
                    class="btn-interactive flex min-h-[60px] flex-col justify-center rounded-md px-4 py-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedTab === 'disetujui' ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800' : 'border border-slate-400 bg-subtle hover:border-primary dark:border-slate-600 dark:bg-slate-800/60 dark:hover:border-sky-400' }}"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Sudah Disetujui Kepala Staff IT ({{ $counts['disetujui'] }})</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Ticket diteruskan ke persetujuan Kepala KSR</span>
                </a>

                <a
                    href="{{ route('it-head.tickets.index', ['filter' => 'direject']) }}"
                    @if ($selectedTab === 'direject') aria-current="page" @endif
                    class="btn-interactive flex min-h-[60px] flex-col justify-center rounded-md px-4 py-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedTab === 'direject' ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800' : 'border border-slate-400 bg-subtle hover:border-primary dark:border-slate-600 dark:bg-slate-800/60 dark:hover:border-sky-400' }}"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Tidak Disetujui Kepala Staff IT ({{ $counts['direject'] }})</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Ticket ditolak oleh Kepala Staff IT</span>
                </a>
            </div>
        </section>

        {{-- Daftar tiket sesuai tab terpilih --}}
        <section aria-labelledby="daftar-tiket-ithead-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="daftar-tiket-ithead-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    @if ($selectedTab === 'disetujui')
                        Ticket Diteruskan ke Persetujuan Kepala KSR
                    @elseif ($selectedTab === 'direject')
                        Ticket Ditolak oleh Kepala Staff IT
                    @else
                        Proses Permintaan Persetujuan
                    @endif
                </h2>
            </div>

            @if ($tickets->isEmpty())
                <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-medium text-ink dark:text-slate-100">
                        Belum ada ticket pada kategori ini.
                    </p>
                </div>
            @else
                <div class="mt-5 space-y-4">
                    @foreach ($tickets as $ticket)
                        <article class="rounded-md border border-line bg-subtle p-4 md:p-5 dark:border-slate-700 dark:bg-slate-800/70">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                            {{ $ticket->ticket_code }}
                                        </span>
                                        @if ($ticket->isApprovedByItHead())
                                            <span class="rounded-sm border border-emerald-600/50 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                                                Diteruskan ke Persetujuan Kepala KSR
                                            </span>
                                        @elseif ($ticket->isRejectedByItHead())
                                            <span class="rounded-sm border border-rose-600/50 bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-900 dark:border-rose-500/60 dark:bg-rose-950/60 dark:text-rose-200">
                                                Ditolak Kepala Staff IT
                                            </span>
                                        @else
                                            <span class="rounded-sm border border-amber-600/50 bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-900 dark:border-amber-500/60 dark:bg-amber-950/60 dark:text-amber-200">
                                                Belum Disetujui
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="break-words text-base font-semibold text-ink dark:text-white">
                                        {{ $ticket->title }}
                                    </h3>

                                    <p class="text-xs text-slate-600 dark:text-slate-300">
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

                                    <p class="text-xs text-ink-secondary dark:text-slate-200">
                                        <span class="font-semibold">{{ $ticket->isPendingApproval() || $ticket->isApprovedByItHead() ? 'Status pengajuan:' : 'Status pengerjaan:' }}</span>
                                        {{ $ticket->progress_note ?: $ticket->workStatusLabel() }}
                                    </p>

                                    @if ($ticket->description)
                                        <p class="pt-1 text-sm text-ink-secondary dark:text-slate-200">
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
                                        class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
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
