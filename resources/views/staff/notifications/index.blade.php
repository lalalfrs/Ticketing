<x-app-layout title="Manajemen Notifikasi">
    <x-slot name="header">
        <x-page-banner
            title="Manajemen Notifikasi"
            subtitle="Menampilkan seluruh notifikasi yang dikirimkan pada sistem ticketing."
            badge="Karyawan / Staff"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    ← Kembali ke Dashboard
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <section
        aria-labelledby="seluruh-notifikasi-heading"
        class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
    >
        <div class="flex items-center gap-2.5">
            <h2 id="seluruh-notifikasi-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                Seluruh Notifikasi
            </h2>
            <span class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300">
                {{ $notifications->count() }}
            </span>
        </div>

        @if ($notifications->isEmpty())
            <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                    Belum ada notifikasi yang tersedia saat ini.
                </p>
            </div>
        @else
            <div class="mt-4 grid grid-cols-1 gap-3.5 md:grid-cols-2">
                @foreach ($notifications as $notification)
                    @php
                        $isNew = in_array((int) $notification->id, $unreadNotificationIds ?? [], true);
                    @endphp
                    <article class="flex flex-col justify-between gap-3 rounded-xl border bg-white p-4 dark:bg-[#0B1325] {{ $isNew ? 'border-mnc-blue/70 dark:border-sky-400/70' : 'border-[#D6E2F5] dark:border-[#22365A]' }}">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                        {{ $notification->ticket?->ticket_code ? '#'.$notification->ticket->ticket_code : 'Notifikasi Umum' }}
                                    </span>
                                    @if ($isNew)
                                        <span class="inline-flex items-center rounded-full bg-rose-700 px-2 py-0.5 text-[10px] font-semibold text-white dark:bg-rose-500 dark:text-slate-950">
                                            Baru
                                        </span>
                                    @endif
                                </div>
                                <span class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                    {{ $notification->sent_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                </span>
                            </div>

                            @if ($notification->ticket?->title)
                                <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $notification->ticket->title }}
                                </p>
                            @endif

                            <p class="break-words text-sm leading-relaxed text-slate-900 dark:text-slate-100">
                                {{ $notification->message }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-ws-light-border pt-2.5 dark:border-ws-border">
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Pengirim: {{ $notification->sender?->name ?? 'Administrator' }}
                            </p>

                            @if ($notification->ticket && (int) $notification->ticket->user_id === (int) Auth::id())
                                <a
                                    href="{{ route('staff.tickets.show', $notification->ticket) }}"
                                    class="btn-interactive inline-flex min-h-[34px] items-center justify-center rounded-lg border border-ws-light-border bg-ws-light-canvas px-3 py-1 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover"
                                >
                                    Lihat Detail Ticket
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
