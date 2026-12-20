@php
    $stage = $ticket->workflowStage();
@endphp

<x-app-layout title="Detail Tugas">
    <x-slot name="header">
        <x-page-banner
            :title="'Detail Tugas '.$ticket->ticket_code"
            subtitle="Menampilkan rincian lengkap tugas beserta tindakan persetujuan atau penolakan oleh Kepala Staff IT."
            badge="Kepala Staff IT"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('it-head.monitoring.index') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    ← Kembali ke Monitoring Ticket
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

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12">
        <section
            aria-labelledby="detail-tugas-heading"
            class="min-w-0 space-y-5 rounded-2xl border border-ws-light-border bg-white p-5 sm:p-6 xl:col-span-8 dark:border-ws-border dark:bg-ws-surface"
        >
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-ws-light-border pb-4 dark:border-ws-border">
                <div class="min-w-0">
                    <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                        {{ $ticket->ticket_code }}
                    </span>
                    <h2 id="detail-tugas-heading" class="mt-1 break-words text-lg font-semibold text-slate-900 dark:text-slate-100">
                        {{ $ticket->title }}
                    </h2>
                </div>

                @if ($ticket->isCompleted())
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-600/40 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-900 dark:border-emerald-500/50 dark:bg-emerald-950/60 dark:text-emerald-200">
                        <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        <span>Tugas yang Sudah Dikerjakan</span>
                    </span>
                @elseif ($ticket->isNotStarted())
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-400/60 bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-800 dark:border-slate-500 dark:bg-slate-800 dark:text-slate-200">
                        <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-slate-500"></span>
                        <span>Tugas yang Belum Dikerjakan</span>
                    </span>
                @elseif ($ticket->isInProgress())
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-600/40 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-900 dark:border-amber-500/50 dark:bg-amber-950/60 dark:text-amber-200">
                        <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                        <span>Tugas yang Sedang Dikerjakan</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold {{ $ticket->workStatusBadgeClass() }}">
                        <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full {{ $stage['dotClass'] }}"></span>
                        <span>{{ $ticket->workStatusLabel() }}</span>
                    </span>
                @endif
            </div>

            <div class="rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 dark:border-ws-border dark:bg-ws-canvas/60">
                <div class="mb-2 flex items-center justify-between text-xs">
                    <span class="font-semibold text-mnc-navy dark:text-sky-300">Progres Alur Ticket ({{ $stage['step'] }})</span>
                    <span class="font-mono font-semibold tabular-nums text-slate-700 dark:text-slate-200">{{ $stage['percent'] }}%</span>
                </div>
                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                    <div class="h-full rounded-full {{ $stage['barClass'] }}" style="width: {{ $stage['percent'] }}%;"></div>
                </div>
            </div>

            @if ($ticket->rejection_reason)
                <div class="rounded-xl border border-rose-300 bg-rose-50 p-4 dark:border-rose-800 dark:bg-rose-950/40">
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-900 dark:text-rose-300">Alasan Penolakan</p>
                    <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-rose-900 dark:text-rose-100">
                        {{ $ticket->rejection_reason }}
                    </p>
                </div>
            @endif

            <div class="rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 dark:border-ws-border dark:bg-ws-canvas/60">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Deskripsi Tugas</p>
                <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-slate-900 dark:text-slate-100">
                    {{ $ticket->description ?: 'Tidak ada deskripsi tambahan.' }}
                </p>
            </div>

            <div class="rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 dark:border-ws-border dark:bg-ws-canvas/60">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    {{ $ticket->isPendingApproval() || $ticket->isApprovedByItHead() ? 'Status Pengajuan' : 'Catatan Progres' }}
                </p>
                <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-slate-900 dark:text-slate-100">
                    {{ $ticket->progress_note ?: 'Belum ada catatan progres.' }}
                </p>
            </div>

            <x-ticket-approval-comments :ticket="$ticket" />

            @if ($ticket->completion_comment)
                <div class="rounded-xl border border-emerald-300 bg-emerald-50 p-4 dark:border-emerald-800 dark:bg-emerald-950/40">
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-900 dark:text-emerald-300">Komentar Penyelesaian</p>
                    <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-emerald-950 dark:text-emerald-100">
                        {{ $ticket->completion_comment }}
                    </p>
                </div>
            @endif

            @if ($ticket->isPendingApproval())
                <x-it-head-approval-forms
                    :ticket="$ticket"
                    :approve-action="route('it-head.tickets.approve', $ticket)"
                    :reject-action="route('it-head.tickets.reject', $ticket)"
                    id-prefix="detail_approval"
                    redirect-to="detail"
                />
            @endif
        </section>

        <aside class="min-w-0 rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 xl:col-span-4 dark:border-[#243B64] dark:bg-[#121F38]">
            <h3 class="text-sm font-semibold text-mnc-navy dark:text-slate-100">Informasi Tugas</h3>

            <dl class="mt-4 space-y-3">
                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Kode Ticket</dt>
                    <dd class="mt-1 font-mono text-sm font-semibold text-mnc-navy dark:text-sky-300">{{ $ticket->ticket_code }}</dd>
                </div>

                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Pemohon</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $ticket->user?->name ?? 'Tidak tercatat' }}</dd>
                </div>

                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Kategori Ticket</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $ticket->service_category ?: 'Umum' }}</dd>
                </div>

                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Aplikasi Terkait</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $ticket->resolvedApplicationName() ?? 'Tidak tercatat' }}</dd>
                </div>

                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Estimasi &amp; Urgensi</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100">
                        {{ $ticket->estimated_duration ?: 'Belum ditentukan' }}
                        @if ($ticket->urgencyLabel())
                            ({{ $ticket->urgencyLabel() }})
                        @endif
                    </dd>
                </div>

                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Level Complexity</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $ticket->complexityLabel() ?? 'Belum ditentukan' }}</dd>
                </div>

                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Status</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $ticket->workStatusLabel() }}</dd>
                </div>

                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Disetujui Kepala KSR</dt>
                    <dd class="mt-1 font-mono text-xs font-medium tabular-nums text-slate-900 dark:text-slate-100">
                        {{ $ticket->dewan_approved_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Belum disetujui' }}
                    </dd>
                </div>
            </dl>
        </aside>
    </div>
</x-app-layout>
