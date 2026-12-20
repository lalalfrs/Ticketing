<x-app-layout title="Detail Ticket">
    <x-slot name="header">
        <x-page-banner
            :title="'Detail Ticket '.$ticket->ticket_code"
            subtitle="Rincian lengkap ticket yang telah berstatus selesai."
            badge="Status: Selesai"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('admin.tickets.tracking') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    ← Kembali ke Ticket Tracking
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

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12">
        <section
            aria-labelledby="rincian-tiket-heading"
            class="min-w-0 space-y-5 rounded-2xl border border-ws-light-border bg-white p-5 sm:p-6 xl:col-span-8 dark:border-ws-border dark:bg-ws-surface"
        >
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-ws-light-border pb-4 dark:border-ws-border">
                <h2 id="rincian-tiket-heading" class="break-words text-lg font-semibold text-slate-900 dark:text-slate-100">
                    {{ $ticket->title }}
                </h2>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-600/40 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-900 dark:border-emerald-500/50 dark:bg-emerald-950/60 dark:text-emerald-200">
                    <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    <span>Status: Selesai</span>
                </span>
            </div>

            <div class="rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 dark:border-ws-border dark:bg-ws-canvas/60">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Deskripsi Ticket</p>
                <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-slate-900 dark:text-slate-100">
                    {{ $ticket->description ?: 'Tidak ada deskripsi tambahan.' }}
                </p>
            </div>

            <div class="rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 dark:border-ws-border dark:bg-ws-canvas/60">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Catatan Progres Terakhir</p>
                <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-slate-900 dark:text-slate-100">
                    {{ $ticket->progress_note ?: 'Tidak ada catatan progres.' }}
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
        </section>

        <aside class="min-w-0 rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 xl:col-span-4 dark:border-[#243B64] dark:bg-[#121F38]">
            <h3 class="text-sm font-semibold text-mnc-navy dark:text-slate-100">Informasi Ticket</h3>

            <dl class="mt-4 space-y-3">
                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Kode Ticket</dt>
                    <dd class="mt-1 font-mono text-sm font-semibold text-mnc-navy dark:text-sky-300">{{ $ticket->ticket_code }}</dd>
                </div>

                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Pembuat Ticket</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100">
                        {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                        @if ($ticket->user?->username)
                            <span class="font-mono text-xs font-normal text-slate-500 dark:text-slate-400">({{ $ticket->user->username }})</span>
                        @endif
                    </dd>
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
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Tanggal Dibuat</dt>
                    <dd class="mt-1 font-mono text-xs font-medium tabular-nums text-slate-900 dark:text-slate-100">
                        {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                    </dd>
                </div>

                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Tanggal Selesai</dt>
                    <dd class="mt-1 font-mono text-xs font-medium tabular-nums text-slate-900 dark:text-slate-100">
                        {{ $ticket->completed_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                    </dd>
                </div>
            </dl>
        </aside>
    </div>
</x-app-layout>
