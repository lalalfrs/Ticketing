<x-app-layout title="Monitoring Ticket">
    <x-slot name="header">
        <x-page-banner
            title="Monitoring Ticket"
            subtitle="Pantau seluruh tugas yang sudah disetujui Kepala KSR berdasarkan label pengerjaan serta lihat detailnya."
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

    <div class="space-y-6">
        {{-- Lihat label tiket: Semua + 3 branches from flowchart --}}
        <section aria-labelledby="label-tiket-heading" class="rounded-md border border-line bg-white p-5 md:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 id="label-tiket-heading" class="text-base font-semibold text-ink lg:text-lg dark:text-white">
                Lihat Label Ticket
            </h2>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <a
                    href="{{ route('it-head.monitoring.index', ['label' => 'semua']) }}"
                    @if ($selectedLabel === 'semua') aria-current="page" @endif
                    class="btn-interactive flex min-h-[56px] flex-col justify-center rounded-md px-4 py-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedLabel === 'semua' ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800' : 'border border-slate-400 bg-subtle hover:border-primary dark:border-slate-600 dark:bg-slate-800/60 dark:hover:border-sky-400' }}"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Semua Ticket ({{ $counts['semua'] }})</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Seluruh tugas disetujui</span>
                </a>

                <a
                    href="{{ route('it-head.monitoring.index', ['label' => 'sudah_dikerjakan']) }}"
                    @if ($selectedLabel === 'sudah_dikerjakan') aria-current="page" @endif
                    class="btn-interactive flex min-h-[56px] flex-col justify-center rounded-md px-4 py-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedLabel === 'sudah_dikerjakan' ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800' : 'border border-slate-400 bg-subtle hover:border-primary dark:border-slate-600 dark:bg-slate-800/60 dark:hover:border-sky-400' }}"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Tugas yang Sudah Dikerjakan ({{ $counts['sudah_dikerjakan'] }})</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Status selesai</span>
                </a>

                <a
                    href="{{ route('it-head.monitoring.index', ['label' => 'belum_dikerjakan']) }}"
                    @if ($selectedLabel === 'belum_dikerjakan') aria-current="page" @endif
                    class="btn-interactive flex min-h-[56px] flex-col justify-center rounded-md px-4 py-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedLabel === 'belum_dikerjakan' ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800' : 'border border-slate-400 bg-subtle hover:border-primary dark:border-slate-600 dark:bg-slate-800/60 dark:hover:border-sky-400' }}"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Tugas yang Belum Dikerjakan ({{ $counts['belum_dikerjakan'] }})</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Menunggu pengerjaan</span>
                </a>

                <a
                    href="{{ route('it-head.monitoring.index', ['label' => 'sedang_dikerjakan']) }}"
                    @if ($selectedLabel === 'sedang_dikerjakan') aria-current="page" @endif
                    class="btn-interactive flex min-h-[56px] flex-col justify-center rounded-md px-4 py-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedLabel === 'sedang_dikerjakan' ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800' : 'border border-slate-400 bg-subtle hover:border-primary dark:border-slate-600 dark:bg-slate-800/60 dark:hover:border-sky-400' }}"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Tugas yang Sedang Dikerjakan ({{ $counts['sedang_dikerjakan'] }})</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Sedang dalam pengerjaan</span>
                </a>
            </div>
        </section>

        {{-- Daftar tugas yang sudah disetujui Pak Dewan --}}
        <section aria-labelledby="daftar-monitoring-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="daftar-monitoring-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Daftar Tugas Disetujui Kepala KSR
                </h2>
            </div>

            @if ($tickets->isEmpty())
                <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-medium text-ink dark:text-slate-100">
                        Belum ada tugas pada label ini.
                    </p>
                </div>
            @else
                <div class="mt-5 space-y-4">
                    @foreach ($tickets as $ticket)
                        <article class="flex flex-col gap-4 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                        {{ $ticket->ticket_code }}
                                    </span>

                                    @if ($ticket->isCompleted())
                                        <span class="rounded-sm border border-emerald-600/50 bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                                            Tugas yang Sudah Dikerjakan
                                        </span>
                                    @elseif ($ticket->isNotStarted())
                                        <span class="rounded-sm border border-slate-400 bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-800 dark:border-slate-500 dark:bg-slate-700 dark:text-slate-100">
                                            Tugas yang Belum Dikerjakan
                                        </span>
                                    @else
                                        <span class="rounded-sm border border-amber-600/50 bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-900 dark:border-amber-500/60 dark:bg-amber-950/60 dark:text-amber-200">
                                            Tugas yang Sedang Dikerjakan
                                        </span>
                                    @endif
                                </div>

                                <h3 class="break-words text-base font-semibold text-ink dark:text-white">
                                    {{ $ticket->title }}
                                </h3>

                                <p class="text-xs text-slate-600 dark:text-slate-300">
                                    Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                                    @if ($ticket->estimated_duration)
                                        · Estimasi: {{ $ticket->estimated_duration }}
                                    @endif
                                    @if ($ticket->urgencyLabel())
                                        · Urgensi: {{ $ticket->urgencyLabel() }}
                                    @endif
                                    · Diperbarui {{ $ticket->updated_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                </p>

                                <p class="text-xs text-ink-secondary dark:text-slate-200">
                                    <span class="font-semibold">Status pengerjaan:</span>
                                    {{ $ticket->progress_note ?: $ticket->workStatusLabel() }}
                                </p>
                            </div>

                            <a
                                href="{{ route('it-head.monitoring.show', $ticket) }}"
                                class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                            >
                                Lihat Detail
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
