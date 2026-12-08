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
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-ws-md border border-ws-light-border bg-white px-3.5 py-2 text-xs font-medium text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    ← Kembali ke Dashboard
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <section aria-labelledby="seluruh-notifikasi-heading" class="overflow-hidden rounded-ws-lg border border-ws-light-border bg-white dark:border-ws-border dark:bg-ws-surface">
        <div class="border-b border-ws-light-border px-5 py-3.5 dark:border-ws-border">
            <h2 id="seluruh-notifikasi-heading" class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                Seluruh Notifikasi
            </h2>
        </div>

        @if ($notifications->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                    Belum ada notifikasi yang tersedia saat ini.
                </p>
            </div>
        @else
            <div class="divide-y divide-ws-light-border dark:divide-ws-border">
                @foreach ($notifications as $notification)
                    <article class="btn-interactive px-5 py-3.5 hover:bg-ws-light-hover/70 dark:hover:bg-ws-hover">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                {{ $notification->ticket?->ticket_code ? '#'.$notification->ticket->ticket_code : 'Notifikasi Umum' }}
                            </span>
                            @if ($notification->ticket?->title)
                                <span class="text-xs font-medium text-slate-600 dark:text-slate-400">
                                    · {{ $notification->ticket->title }}
                                </span>
                            @endif
                        </div>

                        <p class="mt-1 break-words text-sm leading-relaxed text-slate-900 dark:text-slate-100">
                            {{ $notification->message }}
                        </p>

                        <p class="mt-1 font-mono text-xs tabular-nums text-slate-500 dark:text-slate-400">
                            Pengirim: {{ $notification->sender?->name ?? 'Administrator' }} · {{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                        </p>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
