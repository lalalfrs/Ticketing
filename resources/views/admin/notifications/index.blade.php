<x-app-layout title="Manajemen Notifikasi">
    <x-slot name="header">
        <div class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:p-8 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 border-b-2 border-primary pb-5 sm:flex-row sm:items-center sm:justify-between dark:border-sky-400">
                <div class="space-y-1.5">
                    <h1 class="text-xl font-semibold tracking-tight text-primary sm:text-2xl lg:text-[28px] dark:text-white">
                        Manajemen Notifikasi
                    </h1>
                    <p class="text-sm text-ink-secondary md:text-base dark:text-slate-300">
                        Lihat semua notifikasi yang ada, kirim push notifikasi untuk projek yang belum ditindaklanjuti, atau hapus notifikasi dengan validasi.
                    </p>
                </div>

                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                >
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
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

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8">
        {{-- Branch 1: Push notifikasi -> Pilih projek yang belum ditindaklanjuti -> Kirim notifikasi --}}
        <section
            aria-labelledby="push-notifikasi-heading"
            class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:col-span-5 dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="push-notifikasi-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Push Notifikasi
                </h2>
                <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                    Pilih projek yang belum ditindaklanjuti lalu kirim notifikasi.
                </p>
            </div>

            @if ($pendingTickets->isEmpty())
                <div class="mt-5 rounded-md border border-line bg-subtle p-5 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-medium text-ink dark:text-slate-100">
                        Belum ada projek yang menunggu tindak lanjut.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                        Projek atau tiket berstatus In Progress akan muncul di pilihan ini.
                    </p>
                </div>
            @else
                <form method="POST" action="{{ route('admin.notifications.store') }}" class="mt-5 space-y-5">
                    @csrf

                    <div>
                        <label for="ticket_id" class="block text-sm font-medium text-ink dark:text-slate-200">
                            Pilih Projek yang Belum Ditindaklanjuti
                        </label>
                        <select
                            id="ticket_id"
                            name="ticket_id"
                            required
                            class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
                        >
                            <option value="">Pilih projek...</option>
                            @foreach ($pendingTickets as $ticket)
                                <option value="{{ $ticket->id }}" @selected((string) old('ticket_id') === (string) $ticket->id)>
                                    {{ $ticket->ticket_code }} · {{ $ticket->title }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('ticket_id')" />
                    </div>

                    <div>
                        <label for="notification_message" class="block text-sm font-medium text-ink dark:text-slate-200">
                            Pesan Notifikasi
                        </label>
                        <textarea
                            id="notification_message"
                            name="message"
                            rows="3"
                            required
                            placeholder="Tuliskan pesan tindak lanjut notifikasi..."
                            class="mt-1.5 block w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
                        >{{ old('message') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('message')" />
                    </div>

                    <button
                        type="submit"
                        class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300 dark:focus-visible:ring-sky-300 dark:focus-visible:ring-offset-slate-900"
                    >
                        Kirim Notifikasi
                    </button>
                </form>
            @endif
        </section>

        {{-- Admin dapat melihat semua notifikasi yang ada + Branch 2: Hapus notifikasi -> Validasi --}}
        <section
            aria-labelledby="daftar-notifikasi-heading"
            class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:col-span-7 dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="daftar-notifikasi-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Semua Notifikasi
                </h2>
                <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                    Daftar notifikasi yang telah dikirimkan pada sistem.
                </p>
            </div>

            @if ($notifications->isEmpty())
                <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-medium text-ink dark:text-slate-100">
                        Belum ada notifikasi yang tersimpan.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                        Gunakan formulir Push Notifikasi untuk mengirim notifikasi baru.
                    </p>
                </div>
            @else
                <div class="mt-5 space-y-4">
                    @foreach ($notifications as $notification)
                        <article class="flex flex-col gap-4 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-start sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                            <div class="min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                        {{ $notification->ticket?->ticket_code ?? 'Projek Terhapus' }}
                                    </span>
                                    @if ($notification->ticket?->title)
                                        <span class="text-xs font-medium text-ink-secondary dark:text-slate-300">
                                            · {{ $notification->ticket->title }}
                                        </span>
                                    @endif
                                </div>

                                <p class="break-words text-sm leading-relaxed text-ink dark:text-white">
                                    {{ $notification->message }}
                                </p>

                                <p class="text-xs text-slate-600 dark:text-slate-300">
                                    Dikirim oleh {{ $notification->sender?->name ?? 'Administrator' }} · {{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                </p>
                            </div>

                            <div class="shrink-0">
                                <button
                                    type="button"
                                    x-data=""
                                    x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-notification-{{ $notification->id }}')"
                                    class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                >
                                    Hapus Notifikasi
                                </button>

                                <x-modal name="confirm-delete-notification-{{ $notification->id }}" focusable>
                                    <form method="POST" action="{{ route('admin.notifications.destroy', $notification) }}" class="p-6 dark:bg-slate-900">
                                        @csrf
                                        @method('DELETE')

                                        <h2 class="text-lg font-semibold text-ink dark:text-white">
                                            Validasi Penghapusan Notifikasi
                                        </h2>

                                        <p class="mt-2 text-sm text-ink-secondary dark:text-slate-300">
                                            Apakah Anda yakin ingin menghapus notifikasi untuk <span class="font-semibold text-ink dark:text-white">{{ $notification->ticket?->ticket_code ?? 'projek ini' }}</span>?
                                        </p>

                                        <div class="mt-6 flex flex-wrap justify-end gap-3">
                                            <button
                                                type="button"
                                                x-on:click="$dispatch('close')"
                                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                                            >
                                                Tidak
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
    </div>
</x-app-layout>
