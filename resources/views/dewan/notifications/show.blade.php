<x-app-layout title="Detail Notifikasi Kepala KSR">
    <x-slot name="header">
        <x-page-banner
            title="Detail Notifikasi"
            subtitle="Informasi lengkap notifikasi yang diterima Kepala KSR."
            badge="Kepala KSR"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dewan.notifications.index') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    ← Kembali ke Daftar Notifikasi
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12">
        <section
            aria-labelledby="dewan-detail-notif-heading"
            class="min-w-0 space-y-4 rounded-2xl border border-ws-light-border bg-white p-5 sm:p-6 xl:col-span-8 dark:border-ws-border dark:bg-ws-surface"
        >
            <h2 id="dewan-detail-notif-heading" class="border-b border-ws-light-border pb-3.5 text-base font-semibold text-mnc-navy dark:border-ws-border dark:text-slate-100">
                {{ $notification->ticket?->ticket_code ? 'Notifikasi Ticket '.$notification->ticket->ticket_code : 'Detail Notifikasi' }}
            </h2>

            <div class="rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 dark:border-ws-border dark:bg-ws-canvas/60">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Isi Pesan Notifikasi</p>
                <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-slate-900 dark:text-slate-100">
                    {{ $notification->message }}
                </p>
            </div>

            @if ($notification->ticket)
                @php
                    $isPendingKsr = $notification->ticket->status === \App\Models\Ticket::STATUS_PENDING_KSR;
                    $ticketActionUrl = $isPendingKsr
                        ? route('dewan.approvals.index', ['ticket' => $notification->ticket->id])
                        : route('dewan.history.show', $notification->ticket);
                    $ticketActionLabel = $isPendingKsr
                        ? 'Tinjau di Persetujuan Permintaan'
                        : 'Lihat Detail Ticket';
                @endphp
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a
                        href="{{ $ticketActionUrl }}"
                        class="btn-interactive inline-flex min-h-[40px] items-center justify-center rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                    >
                        {{ $ticketActionLabel }}
                    </a>
                </div>
            @endif
        </section>

        <aside class="min-w-0 rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 xl:col-span-4 dark:border-[#243B64] dark:bg-[#121F38]">
            <h3 class="text-sm font-semibold text-mnc-navy dark:text-slate-100">Informasi Pengiriman</h3>

            <dl class="mt-4 space-y-3">
                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Pengirim</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $notification->sender?->name ?? 'Administrator' }}</dd>
                </div>

                <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Waktu Dikirim</dt>
                    <dd class="mt-1 font-mono text-xs tabular-nums text-slate-900 dark:text-slate-100">
                        {{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                    </dd>
                </div>

                @if ($notification->ticket)
                    <div class="rounded-xl border border-[#D6E2F5] bg-white p-3.5 dark:border-[#22365A] dark:bg-[#0B1325]">
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Ticket Terkait</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100">
                            {{ $notification->ticket->ticket_code }} ({{ $notification->ticket->title }})
                        </dd>
                    </div>
                @endif
            </dl>
        </aside>
    </div>
</x-app-layout>
