<x-app-layout title="Manajemen Ticket Kepala KSR">
    <x-slot name="header">
        <x-page-banner
            title="Manajemen Ticket"
            subtitle="Daftar seluruh ticket yang dikirim dari Kepala Staff IT. Pilih ticket untuk melihat progres, detail penolakan, atau melanjutkan ke persetujuan permintaan."
            badge="Kepala KSR"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dewan.dashboard') }}"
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

    <div class="space-y-6">
        {{-- Filter kategori status sesuai alur flowchart Dewan --}}
        <section aria-labelledby="dewan-filter-tiket-heading" class="rounded-md border border-line bg-white p-5 md:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 id="dewan-filter-tiket-heading" class="text-base font-semibold text-ink lg:text-lg dark:text-white">
                Filter Status Ticket dari Kepala Staff IT
            </h2>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <a
                    href="{{ route('dewan.tickets.index', ['filter' => 'semua']) }}"
                    @if ($selectedFilter === 'semua') aria-current="page" @endif
                    class="btn-interactive flex min-h-[60px] flex-col justify-center rounded-md px-4 py-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedFilter === 'semua' ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800' : 'border border-slate-400 bg-subtle hover:border-primary dark:border-slate-600 dark:bg-slate-800/60 dark:hover:border-sky-400' }}"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Semua Ticket ({{ $counts['semua'] }})</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Seluruh kiriman Kepala Staff IT</span>
                </a>

                <a
                    href="{{ route('dewan.tickets.index', ['filter' => 'disetujui']) }}"
                    @if ($selectedFilter === 'disetujui') aria-current="page" @endif
                    class="btn-interactive flex min-h-[60px] flex-col justify-center rounded-md px-4 py-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedFilter === 'disetujui' ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800' : 'border border-slate-400 bg-subtle hover:border-primary dark:border-slate-600 dark:bg-slate-800/60 dark:hover:border-sky-400' }}"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Sudah Disetujui Kepala KSR ({{ $counts['disetujui'] }})</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Status: Ticket in progress</span>
                </a>

                <a
                    href="{{ route('dewan.tickets.index', ['filter' => 'direject']) }}"
                    @if ($selectedFilter === 'direject') aria-current="page" @endif
                    class="btn-interactive flex min-h-[60px] flex-col justify-center rounded-md px-4 py-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedFilter === 'direject' ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800' : 'border border-slate-400 bg-subtle hover:border-primary dark:border-slate-600 dark:bg-slate-800/60 dark:hover:border-sky-400' }}"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Tidak Disetujui Kepala KSR ({{ $counts['direject'] }})</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Ticket rejected by Kepala KSR</span>
                </a>

                <a
                    href="{{ route('dewan.tickets.index', ['filter' => 'belum_disetujui']) }}"
                    @if ($selectedFilter === 'belum_disetujui') aria-current="page" @endif
                    class="btn-interactive flex min-h-[60px] flex-col justify-center rounded-md px-4 py-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedFilter === 'belum_disetujui' ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800' : 'border border-slate-400 bg-subtle hover:border-primary dark:border-slate-600 dark:bg-slate-800/60 dark:hover:border-sky-400' }}"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Belum Disetujui ({{ $counts['belum_disetujui'] }})</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Diarahkan ke Persetujuan Permintaan</span>
                </a>
            </div>
        </section>

        {{-- Daftar tiket --}}
        <section aria-labelledby="dewan-daftar-tiket-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="dewan-daftar-tiket-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Daftar Ticket dari Kepala Staff IT
                </h2>
            </div>

            @if ($tickets->isEmpty())
                <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-medium text-ink dark:text-slate-100">
                        Belum ada ticket pada kategori ini.
                    </p>
                    <p class="mt-1 text-xs text-ink-muted dark:text-slate-300">
                        Ticket akan tampil di sini setelah Kepala Staff IT menyetujui dan meneruskan permintaan ke Kepala KSR.
                    </p>
                </div>
            @else
                <div class="mt-5 space-y-4">
                    @foreach ($tickets as $ticket)
                        @php
                            $statusBadge = match ($ticket->status) {
                                \App\Models\Ticket::STATUS_IN_PROGRESS => ['label' => 'Disetujui Kepala KSR · Ticket in progress', 'class' => 'border-emerald-600/40 bg-emerald-50 text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200'],
                                \App\Models\Ticket::STATUS_SELESAI => ['label' => 'Selesai (Disetujui Kepala KSR)', 'class' => 'border-emerald-600/40 bg-emerald-50 text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200'],
                                \App\Http\Controllers\Dewan\TicketManagementController::STATUS_REJECTED_KSR => ['label' => 'Ticket rejected by Kepala KSR', 'class' => 'border-rose-600/40 bg-rose-50 text-rose-900 dark:border-rose-500/60 dark:bg-rose-950/60 dark:text-rose-200'],
                                default => ['label' => 'Belum Disetujui Kepala KSR', 'class' => 'border-amber-600/40 bg-amber-50 text-amber-900 dark:border-amber-500/60 dark:bg-amber-950/60 dark:text-amber-200'],
                            };
                        @endphp

                        <article class="rounded-md border border-line bg-subtle p-4 md:p-5 dark:border-slate-700 dark:bg-slate-800/70">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0 space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-semibold text-primary dark:text-sky-300">{{ $ticket->ticket_code }}</span>
                                        <span class="rounded-sm border px-2.5 py-0.5 text-xs font-semibold {{ $statusBadge['class'] }}">
                                            {{ $statusBadge['label'] }}
                                        </span>
                                        @if ($ticket->service_category)
                                            <span class="rounded-sm border border-primary/30 bg-primary-soft px-2 py-0.5 text-xs font-medium text-primary dark:border-sky-400/40 dark:bg-slate-700 dark:text-sky-300">
                                                {{ $ticket->service_category }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="break-words text-base font-semibold text-ink dark:text-white">{{ $ticket->title }}</h3>

                                    <p class="text-xs text-slate-600 dark:text-slate-300">
                                        Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                                        @if ($ticket->estimated_duration)
                                            · Estimasi: {{ $ticket->estimated_duration }}
                                        @endif
                                        @if ($ticket->urgency)
                                            · Urgensi: {{ $ticket->urgencyLabel() }}
                                        @endif
                                    </p>

                                    <p class="text-xs text-ink-secondary dark:text-slate-200">
                                        <span class="font-semibold">Status pengerjaan:</span>
                                        {{ $ticket->progress_note ?: $ticket->workStatusLabel() }}
                                        · Diperbarui {{ $ticket->updated_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                    </p>
                                </div>

                                <div class="flex shrink-0 flex-wrap items-center gap-2.5">
                                    @if ($ticket->status === \App\Models\Ticket::STATUS_PENDING_KSR)
                                        <a
                                            href="{{ route('dewan.tickets.show', $ticket) }}"
                                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                        >
                                            Tindak Lanjuti Persetujuan
                                        </a>
                                    @elseif ($ticket->status === \App\Http\Controllers\Dewan\TicketManagementController::STATUS_REJECTED_KSR)
                                        <a
                                            href="{{ route('dewan.tickets.show', $ticket) }}"
                                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                        >
                                            Lihat Ticket Ditolak
                                        </a>
                                    @else
                                        <a
                                            href="{{ route('dewan.tickets.show', $ticket) }}"
                                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400"
                                        >
                                            Lihat Ticket Disetujui
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
