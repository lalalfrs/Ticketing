<x-app-layout title="Detail Notifikasi">
    <x-slot name="header">
        <x-page-banner
            title="Detail Notifikasi"
            subtitle="Menampilkan rincian lengkap notifikasi yang dipilih."
            badge="Kepala Staff IT"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('it-head.notifications.index') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Kembali ke Semua Notifikasi
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <section aria-labelledby="rincian-notifikasi-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <h2 id="rincian-notifikasi-heading" class="border-b border-line pb-4 text-lg font-semibold text-ink lg:text-xl dark:border-slate-800 dark:text-white">
            {{ $notification->ticket?->ticket_code ? $notification->ticket->ticket_code.' · '.$notification->ticket->title : 'Notifikasi Sistem' }}
        </h2>

        <dl class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Pengirim</dt>
                <dd class="mt-1 text-base font-semibold text-ink dark:text-white">
                    {{ $notification->sender?->name ?? 'Administrator' }}
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Waktu Terkirim</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                    {{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 md:col-span-2 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Isi Pesan Notifikasi</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-ink dark:text-slate-100">
                    {{ $notification->message }}
                </dd>
            </div>
        </dl>
    </section>
</x-app-layout>
