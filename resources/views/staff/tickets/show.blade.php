<x-app-layout :title="'Detail Ticket '.$ticket->ticket_code">
    <x-slot name="header">
        <x-page-banner
            :title="'Detail Ticket '.$ticket->ticket_code"
            subtitle="Pantau informasi lengkap, status persetujuan, estimasi, dan riwayat pengerjaan ticket yang Anda ajukan."
            badge="Karyawan / Staff"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-ws-md border border-ws-light-border bg-white px-3.5 py-2 text-xs font-medium text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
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

    <section aria-labelledby="staff-detail-tiket-heading" class="rounded-ws-lg border border-ws-light-border bg-white p-5 md:p-6 dark:border-ws-border dark:bg-ws-surface">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-ws-light-border pb-4 dark:border-ws-border">
            <h2 id="staff-detail-tiket-heading" class="break-words text-base font-semibold text-slate-900 lg:text-lg dark:text-slate-100">
                {{ $ticket->title }}
            </h2>

            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $ticket->workStatusBadgeClass() }}">
                {{ $ticket->workStatusLabel() }}
            </span>
        </div>

        <dl class="mt-5 grid grid-cols-1 gap-3 md:grid-cols-2">
            <div class="rounded-ws-md border border-ws-light-border bg-ws-light-canvas p-3.5 dark:border-ws-border dark:bg-ws-canvas/60">
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Kode Ticket</dt>
                <dd class="mt-1 font-mono text-sm font-semibold tabular-nums text-mnc-navy dark:text-sky-300">#{{ $ticket->ticket_code }}</dd>
            </div>

            <div class="rounded-ws-md border border-ws-light-border bg-ws-light-canvas p-3.5 dark:border-ws-border dark:bg-ws-canvas/60">
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Kategori Ticket</dt>
                <dd class="mt-1 text-sm font-medium text-slate-900 dark:text-slate-100">{{ $ticket->service_category ?: 'Umum' }}</dd>
            </div>

            <div class="rounded-ws-md border border-ws-light-border bg-ws-light-canvas p-3.5 dark:border-ws-border dark:bg-ws-canvas/60">
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Aplikasi Terkait</dt>
                <dd class="mt-1 text-sm font-medium text-slate-900 dark:text-slate-100">{{ $ticket->resolvedApplicationName() ?? 'Tidak tercatat' }}</dd>
            </div>

            <div class="rounded-ws-md border border-ws-light-border bg-ws-light-canvas p-3.5 dark:border-ws-border dark:bg-ws-canvas/60">
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Tanggal Diajukan</dt>
                <dd class="mt-1 font-mono text-sm tabular-nums text-slate-900 dark:text-slate-100">
                    {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                </dd>
            </div>

            <div class="rounded-ws-md border border-ws-light-border bg-ws-light-canvas p-3.5 dark:border-ws-border dark:bg-ws-canvas/60">
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Estimasi &amp; Urgensi</dt>
                <dd class="mt-1 text-sm font-medium text-slate-900 dark:text-slate-100">
                    {{ $ticket->estimated_duration ?: 'Belum ditentukan' }}
                    @if ($ticket->urgencyLabel())
                        ({{ $ticket->urgencyLabel() }})
                    @endif
                </dd>
            </div>

            <div class="rounded-ws-md border border-ws-light-border bg-ws-light-canvas p-3.5 dark:border-ws-border dark:bg-ws-canvas/60">
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Level Complexity</dt>
                <dd class="mt-1 text-sm font-medium text-slate-900 dark:text-slate-100">
                    {{ $ticket->complexityLabel() ?? 'Belum ditentukan' }}
                </dd>
            </div>

            @if ($ticket->completed_at)
                <div class="rounded-ws-md border border-ws-light-border bg-ws-light-canvas p-3.5 md:col-span-2 dark:border-ws-border dark:bg-ws-canvas/60">
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Tanggal Selesai</dt>
                    <dd class="mt-1 font-mono text-sm tabular-nums text-slate-900 dark:text-slate-100">
                        {{ $ticket->completed_at->locale('id')->translatedFormat('d F Y, H:i') }}
                    </dd>
                </div>
            @endif

            @if ($ticket->rejection_reason)
                <div class="rounded-ws-md border border-rose-300 bg-rose-50 p-3.5 md:col-span-2 dark:border-rose-800 dark:bg-rose-950/40">
                    <dt class="text-xs font-medium uppercase tracking-wider text-rose-900 dark:text-rose-300">Alasan Penolakan</dt>
                    <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-rose-900 dark:text-rose-100">
                        {{ $ticket->rejection_reason }}
                    </dd>
                </div>
            @endif

            <div class="rounded-ws-md border border-ws-light-border bg-ws-light-canvas p-3.5 md:col-span-2 dark:border-ws-border dark:bg-ws-canvas/60">
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Deskripsi Permintaan</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-900 dark:text-slate-100">
                    {{ $ticket->description ?: 'Tidak ada deskripsi tambahan.' }}
                </dd>
            </div>

            <div class="rounded-ws-md border border-ws-light-border bg-ws-light-canvas p-3.5 md:col-span-2 dark:border-ws-border dark:bg-ws-canvas/60">
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    {{ $ticket->isPendingApproval() || $ticket->isApprovedByItHead() ? 'Status Pengajuan' : 'Catatan Progres' }}
                </dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-900 dark:text-slate-100">
                    {{ $ticket->progress_note ?: $ticket->workStatusLabel() }}
                </dd>
            </div>

            @if ($ticket->completion_comment)
                <div class="rounded-ws-md border border-emerald-300 bg-emerald-50 p-3.5 md:col-span-2 dark:border-emerald-800 dark:bg-emerald-950/40">
                    <dt class="text-xs font-medium uppercase tracking-wider text-emerald-900 dark:text-emerald-300">Komentar Penyelesaian</dt>
                    <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-emerald-950 dark:text-emerald-100">
                        {{ $ticket->completion_comment }}
                    </dd>
                </div>
            @endif
        </dl>

        @if ($ticket->isInProgress())
            <div class="mt-6 border-t border-line pt-5 dark:border-slate-800">
                <x-complete-ticket-modal
                    :ticket="$ticket"
                    :action="route('staff.tickets.complete', $ticket)"
                    :modal-name="'confirm-complete-staff-detail-'.$ticket->id"
                    redirect-to="show"
                    trigger-class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400"
                />
            </div>
        @endif
    </section>
</x-app-layout>
