<x-app-layout title="Pembuatan Ticket">
    <x-slot name="header">
        <x-page-banner
            title="Pembuatan Ticket"
            subtitle="Isi formulir permintaan untuk membuat dan mengirim ticket baru dari akun Kepala Staff IT."
            badge="Kepala Staff IT"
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

    @if ($errors->has('completion_comment'))
        <div
            role="alert"
            class="mb-6 rounded-md border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ $errors->first('completion_comment') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8">
        <section
            aria-labelledby="form-buat-tiket-ithead-heading"
            class="rounded-md border border-line bg-white p-5 md:p-7 lg:col-span-6 dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="form-buat-tiket-ithead-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Formulir Permintaan Ticket
                </h2>
                <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                    Pilih kategori, isi judul permintaan, pilih aplikasi terkait, lalu lengkapi deskripsi ticket.
                </p>
            </div>

            <x-ticket-create-form
                :action="route('it-head.tickets.store')"
                :categories="$categories"
                :applications="$applications"
                id-prefix="ithead_ticket"
                title-placeholder="Contoh: Penambahan modul integrasi pembayaran SIK"
                description-placeholder="Jelaskan detail permintaan ticket untuk persetujuan Kepala KSR..."
            />
        </section>

        <section
            aria-labelledby="daftar-tiket-ithead-dibuat-heading"
            class="rounded-md border border-line bg-white p-5 md:p-7 lg:col-span-6 dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="daftar-tiket-ithead-dibuat-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Ticket yang Anda Ajukan
                </h2>
            </div>

            @if ($myTickets->isEmpty())
                <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-medium text-ink dark:text-slate-100">
                        Belum ada ticket yang diajukan.
                    </p>
                </div>
            @else
                <div class="mt-5 space-y-3">
                    @foreach ($myTickets as $ticket)
                        <article class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-primary dark:text-sky-300">{{ $ticket->ticket_code }}</span>
                                @if ($ticket->isApprovedByItHead())
                                    <span class="rounded-sm border border-indigo-600/50 bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-900 dark:border-indigo-400/60 dark:bg-indigo-950/60 dark:text-indigo-200">
                                        Sedang Diajukan kepada Kepala KSR
                                    </span>
                                @elseif ($ticket->status === \App\Http\Controllers\Dewan\TicketManagementController::STATUS_REJECTED_KSR)
                                    <span class="rounded-sm border border-rose-600/50 bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-900 dark:border-rose-500/60 dark:bg-rose-950/60 dark:text-rose-200">
                                        Ditolak Kepala KSR
                                    </span>
                                @elseif ($ticket->isInProgress())
                                    <span class="rounded-sm border border-amber-600/50 bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-900 dark:border-amber-500/60 dark:bg-amber-950/60 dark:text-amber-200">
                                        In Progress
                                    </span>
                                @elseif ($ticket->isCompleted())
                                    <span class="rounded-sm border border-emerald-600/50 bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                                        Selesai
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-1.5 break-words text-sm font-semibold text-ink dark:text-white">{{ $ticket->title }}</h3>

                            @if ($ticket->service_category || $ticket->resolvedApplicationName())
                                <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">
                                    @if ($ticket->service_category)
                                        Kategori: {{ $ticket->service_category }}
                                    @endif
                                    @if ($ticket->service_category && $ticket->resolvedApplicationName())
                                        ·
                                    @endif
                                    @if ($ticket->resolvedApplicationName())
                                        Aplikasi: {{ $ticket->resolvedApplicationName() }}
                                    @endif
                                </p>
                            @endif

                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                                Diajukan {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                            </p>

                            @if ($ticket->isInProgress())
                                <div class="mt-3 border-t border-line pt-3 dark:border-slate-700">
                                    <x-complete-ticket-modal
                                        :ticket="$ticket"
                                        :action="route('it-head.tickets.complete', $ticket)"
                                        :modal-name="'confirm-complete-ithead-ticket-'.$ticket->id"
                                    />
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
