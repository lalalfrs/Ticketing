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
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Kembali ke Dashboard
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <section aria-labelledby="seluruh-notifikasi-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-line pb-4 dark:border-slate-800">
            <h2 id="seluruh-notifikasi-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                Seluruh Notifikasi
            </h2>
        </div>

        @if ($notifications->isEmpty())
            <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                <p class="text-sm font-medium text-ink dark:text-slate-100">
                    Belum ada notifikasi yang tersedia saat ini.
                </p>
            </div>
        @else
            <div class="mt-5 space-y-4">
                @foreach ($notifications as $notification)
                    <article class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                {{ $notification->ticket?->ticket_code ?? 'Notifikasi Umum' }}
                            </span>
                            @if ($notification->ticket?->title)
                                <span class="text-xs font-medium text-ink-secondary dark:text-slate-300">
                                    · {{ $notification->ticket->title }}
                                </span>
                            @endif
                        </div>

                        <p class="mt-1.5 break-words text-sm leading-relaxed text-ink dark:text-white">
                            {{ $notification->message }}
                        </p>

                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                            Pengirim: {{ $notification->sender?->name ?? 'Administrator' }} · {{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                        </p>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
