<x-app-layout title="Ticket Tracking">
    <x-slot name="header">
        <x-page-banner
            title="Ticket Tracking"
            subtitle="Pantau semua progres ticket yang ada, perbarui progres pengerjaan, atau ubah status ticket yang sudah selesai."
            badge="Administrator"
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

    @if (session('status'))
        <div
            role="status"
            aria-live="polite"
            class="mb-6 rounded-md border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
        >
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div
            role="alert"
            class="mb-6 rounded-md border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ $errors->first() }}
        </div>
    @endif

    <section aria-labelledby="daftar-progres-tiket-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-line pb-4 dark:border-slate-800">
            <h2 id="daftar-progres-tiket-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                Daftar Progres Ticket
            </h2>
        </div>

        @if ($tickets->isEmpty())
            <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                <p class="text-sm font-medium text-ink dark:text-slate-100">
                    Belum ada ticket yang tercatat di sistem.
                </p>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                    Progres ticket yang masuk akan muncul pada daftar ini secara otomatis.
                </p>
            </div>
        @else
            <div class="mt-5 space-y-5">
                @foreach ($tickets as $ticket)
                    <article class="rounded-md border border-line bg-subtle p-4 md:p-5 dark:border-slate-700 dark:bg-slate-800/70">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                        {{ $ticket->ticket_code }}
                                    </span>
                                    @if ($ticket->isInProgress())
                                        <span class="inline-flex items-center rounded-sm border border-amber-600/50 bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-900 dark:border-amber-500/60 dark:bg-amber-950/60 dark:text-amber-200">
                                            Status: In Progress
                                        </span>
                                    @elseif ($ticket->isCompleted())
                                        <span class="inline-flex items-center rounded-sm border border-emerald-600/50 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                                            Status: Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-sm border px-2.5 py-0.5 text-xs font-semibold {{ $ticket->workStatusBadgeClass() }}">
                                            {{ $ticket->workStatusLabel() }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="break-words text-base font-semibold text-ink md:text-lg dark:text-white">
                                    {{ $ticket->title }}
                                </h3>

                                <p class="text-xs text-slate-600 dark:text-slate-300">
                                    Pembuat: {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                                    @if ($ticket->service_category)
                                        · Kategori: {{ $ticket->service_category }}
                                    @endif
                                    @if ($ticket->resolvedApplicationName())
                                        · Aplikasi: {{ $ticket->resolvedApplicationName() }}
                                    @endif
                                    · Dibuat {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                </p>

                                @if ($ticket->progress_note)
                                    <p class="pt-1 text-sm text-ink-secondary dark:text-slate-200">
                                        {{ $ticket->isPendingApproval() || $ticket->isApprovedByItHead() ? 'Status pengajuan:' : 'Progres saat ini:' }} {{ $ticket->progress_note }}
                                    </p>
                                @endif
                            </div>

                            @if ($ticket->isCompleted())
                                <a
                                    href="{{ route('admin.tickets.show', $ticket) }}"
                                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                                >
                                    Lihat Detail Ticket
                                </a>
                            @endif
                        </div>

                        @if ($ticket->isInProgress())
                            <div class="mt-4 grid grid-cols-1 gap-4 border-t border-line pt-4 lg:grid-cols-12 dark:border-slate-700">
                                <form
                                    method="POST"
                                    action="{{ route('admin.tickets.progress', $ticket) }}"
                                    class="space-y-3 lg:col-span-8"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <div>
                                        <label
                                            for="progress_note_{{ $ticket->id }}"
                                            class="block text-xs font-semibold text-ink dark:text-slate-200"
                                        >
                                            Update Progress (Status tetap In Progress)
                                        </label>
                                        <textarea
                                            id="progress_note_{{ $ticket->id }}"
                                            name="progress_note"
                                            rows="2"
                                            required
                                            placeholder="Tuliskan catatan progres pengerjaan ticket..."
                                            class="mt-1.5 block w-full rounded-sm border border-slate-500 bg-white px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
                                        >{{ old('progress_note', $ticket->progress_note) }}</textarea>
                                    </div>

                                    <button
                                        type="submit"
                                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                                    >
                                        Update Progress
                                    </button>
                                </form>

                                <div class="flex flex-col justify-between rounded-md border border-line bg-white p-4 lg:col-span-4 dark:border-slate-700 dark:bg-slate-900">
                                    <div>
                                        <p class="text-xs font-semibold text-ink dark:text-slate-200">
                                            Sudah selesai?
                                        </p>
                                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                                            Ubah status menjadi Selesai untuk menampilkan detail ticket.
                                        </p>
                                    </div>

                                    <div class="mt-3">
                                        <x-complete-ticket-modal
                                            :ticket="$ticket"
                                            :action="route('admin.tickets.complete', $ticket)"
                                            :modal-name="'confirm-complete-admin-ticket-'.$ticket->id"
                                            trigger-label="Ubah Status ke Selesai"
                                            trigger-class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-md border border-emerald-700 bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:border-emerald-400 dark:bg-emerald-400 dark:text-slate-950 dark:hover:bg-emerald-300"
                                        />
                                    </div>
                                </div>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
