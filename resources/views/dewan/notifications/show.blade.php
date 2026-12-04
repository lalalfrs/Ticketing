<x-app-layout title="Detail Notifikasi Dewan">
    <x-slot name="header">
        <x-page-banner
            title="Detail Notifikasi"
            subtitle="Informasi lengkap notifikasi yang diterima Dewan."
            badge="Dewan (Kepala KSR)"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dewan.notifications.index') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Kembali ke Daftar Notifikasi
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <section aria-labelledby="dewan-detail-notif-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-line pb-4 dark:border-slate-800">
            <h2 id="dewan-detail-notif-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                {{ $notification->ticket?->ticket_code ? 'Notifikasi Tiket '.$notification->ticket->ticket_code : 'Detail Notifikasi' }}
            </h2>
        </div>

        <dl class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Pengirim</dt>
                <dd class="mt-1 text-base font-semibold text-ink dark:text-white">{{ $notification->sender?->name ?? 'Administrator' }}</dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Waktu Dikirim</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                    {{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                </dd>
            </div>

            @if ($notification->ticket)
                <div class="rounded-md border border-line bg-subtle p-4 md:col-span-2 dark:border-slate-700 dark:bg-slate-800/70">
                    <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Tiket Terkait</dt>
                    <dd class="mt-1 text-sm font-semibold text-ink md:text-base dark:text-white">
                        {{ $notification->ticket->ticket_code }} ({{ $notification->ticket->title }})
                    </dd>
                </div>
            @endif

            <div class="rounded-md border border-line bg-subtle p-4 md:col-span-2 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Isi Pesan Notifikasi</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-ink md:text-base dark:text-slate-100">
                    {{ $notification->message }}
                </dd>
            </div>
        </dl>
    </section>
</x-app-layout>
