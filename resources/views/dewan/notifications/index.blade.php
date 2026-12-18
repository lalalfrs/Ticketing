<x-app-layout title="Manajemen Notifikasi Kepala KSR">
    <x-slot name="header">
        <x-page-banner
            title="Manajemen Notifikasi"
            subtitle="Lihat semua notifikasi yang masuk untuk Kepala KSR, buka detail notifikasi, atau hapus notifikasi setelah konfirmasi."
            badge="Kepala KSR"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dewan.dashboard') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    ← Kembali ke Dashboard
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

    <section
        aria-labelledby="dewan-notifikasi-heading"
        class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
    >
        <div class="flex items-center gap-2.5">
            <h2 id="dewan-notifikasi-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                Semua Notifikasi ({{ $notifications->count() }})
            </h2>
        </div>

        @if ($notifications->isEmpty())
            <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                    Belum ada notifikasi yang tersedia saat ini.
                </p>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                    Notifikasi pengajuan ticket baru dan keputusan persetujuan akan muncul di sini secara otomatis.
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
                                        {{ $notification->ticket?->ticket_code ?? 'Notifikasi Umum' }}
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

                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Pengirim: {{ $notification->sender?->name ?? 'Administrator' }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-ws-light-border pt-3 dark:border-ws-border">
                            <a
                                href="{{ route('dewan.notifications.show', $notification) }}"
                                class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover"
                            >
                                Detail Notifikasi
                            </a>

                            <button
                                type="button"
                                x-data=""
                                x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-dewan-notif-{{ $notification->id }}')"
                                class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-xl bg-rose-700 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                            >
                                Hapus Notifikasi
                            </button>

                            <x-modal name="confirm-delete-dewan-notif-{{ $notification->id }}" focusable>
                                <form method="POST" action="{{ route('dewan.notifications.destroy', $notification) }}" class="p-6 dark:bg-ws-surface">
                                    @csrf
                                    @method('DELETE')

                                    <h2 class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                                        Konfirmasi Hapus Notifikasi
                                    </h2>

                                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                                        Apakah Anda yakin ingin menghapus notifikasi ini dari daftar?
                                    </p>

                                    <div class="mt-6 flex flex-wrap justify-end gap-2.5">
                                        <button
                                            type="button"
                                            x-on:click="$dispatch('close')"
                                            class="btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-slate-200 dark:hover:bg-ws-hover"
                                        >
                                            Tidak, Batal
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
</x-app-layout>
