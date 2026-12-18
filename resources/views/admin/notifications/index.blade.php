<x-app-layout title="Manajemen Notifikasi">
    <x-slot name="header">
        <x-page-banner
            title="Manajemen Notifikasi"
            subtitle="Lihat semua notifikasi yang ada, kirim push notifikasi untuk projek yang belum ditindaklanjuti, atau hapus notifikasi dengan validasi."
            badge="Administrator"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    â† Kembali ke Dashboard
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
        {{-- Left Column: Push Notifikasi --}}
        <section
            aria-labelledby="push-notifikasi-heading"
            class="min-w-0 rounded-2xl border border-ws-light-border bg-white p-5 sm:p-6 xl:col-span-5 dark:border-ws-border dark:bg-ws-surface"
        >
            <div class="border-b border-ws-light-border pb-3.5 dark:border-ws-border">
                <h2 id="push-notifikasi-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                    Push Notifikasi
                </h2>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                    Pilih projek yang belum ditindaklanjuti lalu kirim notifikasi.
                </p>
            </div>

            @if ($pendingTickets->isEmpty())
                <div class="mt-4 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-5 text-center dark:border-ws-border dark:bg-ws-canvas/60">
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Belum ada projek yang menunggu tindak lanjut.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Projek atau ticket berstatus In Progress akan muncul di pilihan ini.
                    </p>
                </div>
            @else
                <form method="POST" action="{{ route('admin.notifications.store') }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="ticket_id" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
                            Pilih Projek yang Belum Ditindaklanjuti
                        </label>
                        <select
                            id="ticket_id"
                            name="ticket_id"
                            required
                            class="mt-1.5 block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                        >
                            <option value="">Pilih projek...</option>
                            @foreach ($pendingTickets as $ticket)
                                <option value="{{ $ticket->id }}" @selected((string) old('ticket_id') === (string) $ticket->id)>
                                    {{ $ticket->ticket_code }} Â· {{ $ticket->title }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('ticket_id')" />
                    </div>

                    <div>
                        <label for="notification_message" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
                            Pesan Notifikasi
                        </label>
                        <textarea
                            id="notification_message"
                            name="message"
                            rows="3"
                            required
                            placeholder="Tuliskan pesan tindak lanjut notifikasi..."
                            class="mt-1.5 block w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                        >{{ old('message') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('message')" />
                    </div>

                    <button
                        type="submit"
                        class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                    >
                        Kirim Notifikasi
                    </button>
                </form>
            @endif
        </section>

        {{-- Right Column: Contrasting Framed Panel for All Notifications --}}
        <section
            aria-labelledby="daftar-notifikasi-heading"
            class="min-w-0 rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 xl:col-span-7 dark:border-[#243B64] dark:bg-[#121F38]"
        >
            <div class="flex items-center gap-2.5">
                <h2 id="daftar-notifikasi-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                    Semua Notifikasi
                </h2>
                <span class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300">
                    {{ $notifications->count() }}
                </span>
            </div>

            @if ($notifications->isEmpty())
                <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Belum ada notifikasi yang tersimpan.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Gunakan formulir Push Notifikasi untuk mengirim notifikasi baru.
                    </p>
                </div>
            @else
                <div class="mt-4 space-y-3">
                    @foreach ($notifications as $notification)
                        @php
                            $isNew = in_array((int) $notification->id, $unreadNotificationIds ?? [], true);
                        @endphp
                        <article class="flex flex-col gap-3 rounded-xl border bg-white p-4 sm:flex-row sm:items-start sm:justify-between dark:bg-[#0B1325] {{ $isNew ? 'border-mnc-blue/70 dark:border-sky-400/70' : 'border-[#D6E2F5] dark:border-[#22365A]' }}">
                            <div class="min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-semibold text-mnc-navy dark:text-sky-300">
                                        {{ $notification->ticket?->ticket_code ?? 'Projek Terhapus' }}
                                    </span>
                                    @if ($isNew)
                                        <span class="inline-flex items-center rounded-full bg-rose-700 px-2 py-0.5 text-[10px] font-semibold text-white dark:bg-rose-500 dark:text-slate-950">
                                            Baru
                                        </span>
                                    @endif
                                    @if ($notification->ticket?->title)
                                        <span class="text-xs font-medium text-slate-600 dark:text-slate-400">
                                            · {{ $notification->ticket->title }}
                                        </span>
                                    @endif
                                </div>

                                <p class="break-words text-sm leading-relaxed text-slate-900 dark:text-slate-100">
                                    {{ $notification->message }}
                                </p>

                                <p class="font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                    Dikirim oleh {{ $notification->sender?->name ?? 'Administrator' }} · Penerima: {{ $notification->recipient?->name ?? 'Semua Pengguna' }} · {{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                </p>
                            </div>

                            <div class="shrink-0">
                                <button
                                    type="button"
                                    x-data=""
                                    x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-notification-{{ $notification->id }}')"
                                    class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-xl bg-rose-700 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                >
                                    Hapus Notifikasi
                                </button>

                                <x-modal name="confirm-delete-notification-{{ $notification->id }}" focusable>
                                    <form method="POST" action="{{ route('admin.notifications.destroy', $notification) }}" class="p-6 dark:bg-ws-surface">
                                        @csrf
                                        @method('DELETE')

                                        <h2 class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                                            Validasi Penghapusan Notifikasi
                                        </h2>

                                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                                            Apakah Anda yakin ingin menghapus notifikasi untuk <span class="font-semibold text-slate-900 dark:text-white">{{ $notification->ticket?->ticket_code ?? 'projek ini' }}</span>?
                                        </p>

                                        <div class="mt-6 flex flex-wrap justify-end gap-2.5">
                                            <button
                                                type="button"
                                                x-on:click="$dispatch('close')"
                                                class="btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-slate-200 dark:hover:bg-ws-hover"
                                            >
                                                Tidak
                                            </button>

                                            <button
                                                type="submit"
                                                class="btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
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
