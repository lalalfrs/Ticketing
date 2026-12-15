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

    <div class="space-y-5">
        <section aria-labelledby="dewan-filter-tiket-heading" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
            <h2 id="dewan-filter-tiket-heading" class="text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                Filter Status Ticket dari Kepala Staff IT
            </h2>

            <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['key' => 'semua', 'title' => 'Semua Ticket', 'caption' => 'Seluruh kiriman Kepala Staff IT', 'dot' => 'bg-mnc-blue dark:bg-sky-400'],
                    ['key' => 'disetujui', 'title' => 'Sudah Disetujui Kepala KSR', 'caption' => 'Status: Ticket in progress', 'dot' => 'bg-emerald-500'],
                    ['key' => 'direject', 'title' => 'Tidak Disetujui Kepala KSR', 'caption' => 'Ticket rejected by Kepala KSR', 'dot' => 'bg-rose-500'],
                    ['key' => 'belum_disetujui', 'title' => 'Belum Disetujui', 'caption' => 'Diarahkan ke Persetujuan Permintaan', 'dot' => 'bg-amber-500'],
                ] as $item)
                    @php
                        $isActive = $selectedFilter === $item['key'];
                    @endphp
                    <a
                        href="{{ route('dewan.tickets.index', ['filter' => $item['key']]) }}"
                        @if ($isActive) aria-current="page" @endif
                        class="btn-interactive rounded-xl border p-4 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400 {{ $isActive ? 'border-mnc-navy bg-mnc-navy text-white dark:border-mnc-blue dark:bg-mnc-blue' : 'border-ws-light-border bg-ws-light-canvas/60 text-slate-900 hover:border-mnc-blue hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-canvas/60 dark:text-slate-100 dark:hover:border-sky-400 dark:hover:bg-ws-hover' }}"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-2xl font-semibold tabular-nums">{{ $counts[$item['key']] }}</span>
                            <span aria-hidden="true" class="h-2.5 w-2.5 rounded-full {{ $isActive ? 'bg-amber-400' : $item['dot'] }}"></span>
                        </div>
                        <p class="mt-1.5 text-xs font-semibold">{{ $item['title'] }} ({{ $counts[$item['key']] }})</p>
                        <p class="mt-0.5 text-[11px] {{ $isActive ? 'text-sky-200 dark:text-blue-100' : 'text-slate-500 dark:text-slate-400' }}">{{ $item['caption'] }}</p>
                    </a>
                @endforeach
            </div>
        </section>

        <section
            aria-labelledby="dewan-daftar-tiket-heading"
            class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
        >
            <div class="flex items-center gap-2.5">
                <h2 id="dewan-daftar-tiket-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                    Daftar Ticket dari Kepala Staff IT
                </h2>
                <span class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300">
                    {{ $tickets->count() }}
                </span>
            </div>

            @if ($tickets->isEmpty())
                <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Belum ada ticket pada kategori ini.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Ticket akan tampil di sini setelah Kepala Staff IT menyetujui dan meneruskan permintaan ke Kepala KSR.
                    </p>
                </div>
            @else
                <div class="mt-4 grid grid-cols-1 gap-3.5 md:grid-cols-2">
                    @foreach ($tickets as $ticket)
                        @php
                            $stage = $ticket->workflowStage();
                            $statusBadge = match ($ticket->status) {
                                \App\Models\Ticket::STATUS_IN_PROGRESS => ['label' => 'Disetujui Kepala KSR · Ticket in progress', 'class' => 'border-emerald-600/40 bg-emerald-50 text-emerald-900 dark:border-emerald-500/50 dark:bg-emerald-950/60 dark:text-emerald-200'],
                                \App\Models\Ticket::STATUS_SELESAI => ['label' => 'Selesai (Disetujui Kepala KSR)', 'class' => 'border-emerald-600/40 bg-emerald-50 text-emerald-900 dark:border-emerald-500/50 dark:bg-emerald-950/60 dark:text-emerald-200'],
                                \App\Http\Controllers\Dewan\TicketManagementController::STATUS_REJECTED_KSR => ['label' => 'Ticket rejected by Kepala KSR', 'class' => 'border-rose-600/40 bg-rose-50 text-rose-900 dark:border-rose-500/50 dark:bg-rose-950/60 dark:text-rose-200'],
                                default => ['label' => 'Belum Disetujui Kepala KSR', 'class' => 'border-amber-600/40 bg-amber-50 text-amber-900 dark:border-amber-500/50 dark:bg-amber-950/60 dark:text-amber-200'],
                            };
                        @endphp

                        <article class="flex flex-col justify-between gap-3 rounded-xl border border-[#D6E2F5] bg-white p-4 transition-colors hover:border-mnc-blue dark:border-[#22365A] dark:bg-[#0B1325] dark:hover:border-sky-400">
                            <div class="space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">{{ $ticket->ticket_code }}</span>
                                    <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $statusBadge['class'] }}">
                                        <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full {{ $stage['dotClass'] }}"></span>
                                        <span>{{ $statusBadge['label'] }}</span>
                                    </span>
                                </div>

                                <div>
                                    <h3 class="break-words text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $ticket->title }}</h3>

                                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                        Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                                        @if ($ticket->service_category)
                                            · {{ $ticket->service_category }}
                                        @endif
                                        @if ($ticket->estimated_duration)
                                            · Estimasi: {{ $ticket->estimated_duration }}
                                        @endif
                                        @if ($ticket->urgency)
                                            · Urgensi: {{ $ticket->urgencyLabel() }}
                                        @endif
                                    </p>

                                    <p class="mt-1 text-xs text-slate-700 dark:text-slate-300">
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

                                @if ($ticket->status === \App\Models\Ticket::STATUS_PENDING_KSR)
                                    <a
                                        href="{{ route('dewan.tickets.show', $ticket) }}"
                                        class="btn-interactive inline-flex min-h-[36px] items-center justify-center rounded-xl bg-amber-500 px-3.5 py-1.5 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                                    >
                                        Tindak Lanjuti Persetujuan
                                    </a>
                                @elseif ($ticket->status === \App\Http\Controllers\Dewan\TicketManagementController::STATUS_REJECTED_KSR)
                                    <a
                                        href="{{ route('dewan.tickets.show', $ticket) }}"
                                        class="btn-interactive inline-flex min-h-[36px] items-center justify-center rounded-xl bg-rose-700 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                    >
                                        Lihat Ticket Ditolak
                                    </a>
                                @else
                                    <a
                                        href="{{ route('dewan.tickets.show', $ticket) }}"
                                        class="btn-interactive inline-flex min-h-[36px] items-center justify-center rounded-xl bg-emerald-700 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400"
                                    >
                                        Lihat Ticket Disetujui
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
