<x-app-layout title="Manajemen Notifikasi Dewan">
    <x-slot name="header">
        <x-page-banner
            title="Manajemen Notifikasi"
            subtitle="Lihat semua notifikasi yang masuk untuk Dewan, buka detail notifikasi, atau hapus notifikasi setelah validasi konfirmasi."
            badge="Dewan (Kepala KSR)"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dewan.dashboard') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Kembali ke Dashboard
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

    <section aria-labelledby="dewan-notifikasi-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-line pb-4 dark:border-slate-800">
            <h2 id="dewan-notifikasi-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                Semua Notifikasi ({{ $notifications->count() }})
            </h2>
        </div>

        @if ($notifications->isEmpty())
            <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                <p class="text-sm font-medium text-ink dark:text-slate-100">
                    Belum ada notifikasi yang tersedia saat ini.
                </p>
                <p class="mt-1 text-xs text-ink-muted dark:text-slate-300">
                    Notifikasi terkait tindak lanjut tiket akan muncul di sini saat dikirim oleh administrator.
                </p>
            </div>
        @else
            <div class="mt-5 space-y-4">
                @foreach ($notifications as $notification)
                    <article class="flex flex-col gap-4 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                        <div class="min-w-0 space-y-1">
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

                            <p class="break-words text-sm text-ink dark:text-white">
                                {{ $notification->message }}
                            </p>

                            <p class="text-xs text-slate-600 dark:text-slate-300">
                                Pengirim: {{ $notification->sender?->name ?? 'Administrator' }} · {{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                            </p>
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center gap-2.5">
                            <a
                                href="{{ route('dewan.notifications.show', $notification) }}"
                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-700"
                            >
                                Detail Notifikasi
                            </a>

                            <button
                                type="button"
                                x-data=""
                                x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-dewan-notif-{{ $notification->id }}')"
                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                            >
                                Hapus Notifikasi
                            </button>

                            <x-modal name="confirm-delete-dewan-notif-{{ $notification->id }}" focusable>
                                <form method="POST" action="{{ route('dewan.notifications.destroy', $notification) }}" class="p-6 dark:bg-slate-900">
                                    @csrf
                                    @method('DELETE')

                                    <h2 class="text-lg font-semibold text-ink dark:text-white">
                                        Konfirmasi Hapus Notifikasi
                                    </h2>

                                    <p class="mt-2 text-sm text-ink-secondary dark:text-slate-300">
                                        Apakah Anda yakin ingin menghapus notifikasi ini dari daftar?
                                    </p>

                                    <div class="mt-6 flex flex-wrap justify-end gap-3">
                                        <button
                                            type="button"
                                            x-on:click="$dispatch('close')"
                                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100"
                                        >
                                            Tidak, Batal
                                        </button>

                                        <button
                                            type="submit"
                                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                        >
                                            Ya, Hapus Notifikasi
                                        </button>
                                    </div>
                                </form>
                            </x-modal>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
