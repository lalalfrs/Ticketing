<x-app-layout title="History Ticket">
    <x-slot name="header">
        <x-page-banner
            title="History Ticket Pribadi"
            subtitle="Menampilkan seluruh ticket pribadi Anda yang sudah selesai dikerjakan beserta opsi penghapusan riwayat."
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

    @if (session('status'))
        <div
            role="status"
            aria-live="polite"
            class="mb-6 rounded-md border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
        >
            {{ session('status') }}
        </div>
    @endif

    <section aria-labelledby="history-pribadi-heading" class="overflow-hidden rounded-ws-lg border border-ws-light-border bg-white dark:border-ws-border dark:bg-ws-surface">
        <div class="border-b border-ws-light-border px-5 py-3.5 dark:border-ws-border">
            <h2 id="history-pribadi-heading" class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                Ticket Pribadi yang Sudah Dikerjakan
            </h2>
        </div>

        @if ($tickets->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                    Belum ada ticket pribadi yang berstatus selesai.
                </p>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    Ticket Anda yang sudah selesai dikerjakan akan muncul di halaman riwayat ini.
                </p>
            </div>
        @else
            <div class="divide-y divide-ws-light-border dark:divide-ws-border">
                @foreach ($tickets as $ticket)
                    <div class="btn-interactive flex flex-col gap-4 px-5 py-4 hover:bg-ws-light-hover/70 sm:flex-row sm:items-center sm:justify-between dark:hover:bg-ws-hover">
                        <div class="min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                    #{{ $ticket->ticket_code }}
                                </span>
                                <span class="inline-flex rounded-full border border-emerald-300 bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                    Selesai
                                </span>
                            </div>

                            <h3 class="break-words text-sm font-semibold text-slate-900 dark:text-slate-100">
                                {{ $ticket->title }}
                            </h3>

                            @if ($ticket->completion_comment)
                                <p class="text-xs text-ink-secondary dark:text-slate-300">
                                    Komentar penyelesaian: {{ $ticket->completion_comment }}
                                </p>
                            @elseif ($ticket->progress_note)
                                <p class="text-xs text-ink-secondary dark:text-slate-300">
                                    Catatan penyelesaian: {{ $ticket->progress_note }}
                                </p>
                            @endif

                            <p class="text-xs text-slate-600 dark:text-slate-300">
                                Selesai pada {{ $ticket->completed_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                            </p>
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center gap-2">
                            <a
                                href="{{ route('staff.tickets.show', $ticket) }}"
                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-semibold text-ink hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-700"
                            >
                                Lihat Detail
                            </a>

                            <button
                                type="button"
                                x-data=""
                                x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-staff-ticket-{{ $ticket->id }}')"
                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                            >
                                Hapus History
                            </button>

                            <x-modal name="confirm-delete-staff-ticket-{{ $ticket->id }}" focusable>
                                <form method="POST" action="{{ route('staff.tickets.history.destroy', $ticket) }}" class="p-6 dark:bg-slate-900">
                                    @csrf
                                    @method('DELETE')

                                    <h2 class="text-lg font-semibold text-ink dark:text-white">
                                        Konfirmasi Penghapusan History
                                    </h2>

                                    <p class="mt-2 text-sm text-ink-secondary dark:text-slate-300">
                                        Apakah Anda yakin ingin menghapus history ticket <span class="font-semibold text-ink dark:text-white">{{ $ticket->ticket_code }} ({{ $ticket->title }})</span>?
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
                                            Ya, Hapus Ticket
                                        </button>
                                    </div>
                                </form>
                            </x-modal>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
