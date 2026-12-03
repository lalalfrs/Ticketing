<x-app-layout title="History Ticket">
    <x-slot name="header">
        <div class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:p-8 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 border-b-2 border-primary pb-5 sm:flex-row sm:items-center sm:justify-between dark:border-sky-400">
                <div class="space-y-1.5">
                    <h1 class="text-xl font-semibold tracking-tight text-primary sm:text-2xl lg:text-[28px] dark:text-white">
                        History Ticket Pribadi
                    </h1>
                    <p class="text-sm text-ink-secondary md:text-base dark:text-slate-300">
                        Menampilkan semua tiket pribadi Anda yang sudah selesai dikerjakan beserta opsi hapus history.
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

    <section aria-labelledby="history-pribadi-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-line pb-4 dark:border-slate-800">
            <h2 id="history-pribadi-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                Tiket Pribadi yang Sudah Dikerjakan
            </h2>
        </div>

        @if ($tickets->isEmpty())
            <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                <p class="text-sm font-medium text-ink dark:text-slate-100">
                    Belum ada tiket pribadi yang berstatus selesai.
                </p>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                    Tiket Anda yang sudah selesai dikerjakan akan muncul di halaman history ini.
                </p>
            </div>
        @else
            <div class="mt-5 space-y-4">
                @foreach ($tickets as $ticket)
                    <div class="flex flex-col gap-4 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                        <div class="min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                    {{ $ticket->ticket_code }}
                                </span>
                                <span class="inline-flex rounded-sm border border-emerald-600/50 bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                                    Selesai
                                </span>
                            </div>

                            <h3 class="break-words text-base font-semibold text-ink dark:text-white">
                                {{ $ticket->title }}
                            </h3>

                            @if ($ticket->progress_note)
                                <p class="text-xs text-ink-secondary dark:text-slate-300">
                                    Catatan penyelesaian: {{ $ticket->progress_note }}
                                </p>
                            @endif

                            <p class="text-xs text-slate-600 dark:text-slate-300">
                                Selesai pada {{ $ticket->completed_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                            </p>
                        </div>

                        <div class="shrink-0">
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
                                        Validasi Penghapusan History
                                    </h2>

                                    <p class="mt-2 text-sm text-ink-secondary dark:text-slate-300">
                                        Apakah Anda yakin ingin menghapus history tiket <span class="font-semibold text-ink dark:text-white">{{ $ticket->ticket_code }} ({{ $ticket->title }})</span>?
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
                                            Ya, Hapus Tiket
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
