<x-app-layout title="Membuat Ticket">
    <x-slot name="header">
        <x-page-banner
            title="Membuat Ticket"
            subtitle="Isi formulir permintaan untuk membuat ticket baru. Setelah dikirim, ticket akan berstatus Sedang Diajukan kepada Kepala Staff IT."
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

    @if ($errors->has('completion_comment'))
        <div
            role="alert"
            class="mb-6 rounded-md border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ $errors->first('completion_comment') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8">
        {{-- Form request untuk membuat tiket --}}
        <section
            aria-labelledby="form-tiket-heading"
            class="rounded-ws-lg border border-ws-light-border bg-white p-5 md:p-6 lg:col-span-6 dark:border-ws-border dark:bg-ws-surface"
        >
            <div class="border-b border-ws-light-border pb-3.5 dark:border-ws-border">
                <h2 id="form-tiket-heading" class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    Formulir Permintaan Ticket
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                    Lengkapi rincian kebutuhan atau kendala yang ingin diajukan.
                </p>
            </div>

            <x-ticket-create-form
                :action="route('staff.tickets.store')"
                :categories="$categories"
                :applications="$applications"
                :selected-category="$selectedCategory"
                id-prefix="staff_ticket"
                title-placeholder="Contoh: Kendala input nilai pada SIA"
                description-placeholder="Jelaskan detail kendala, penambahan fitur, atau kebutuhan aplikasi baru..."
            />
        </section>

        {{-- Status tiket yang sudah dikirim oleh staff --}}
        <section
            aria-labelledby="tiket-terkirim-heading"
            class="rounded-ws-lg border border-ws-light-border bg-white p-5 md:p-6 lg:col-span-6 dark:border-ws-border dark:bg-ws-surface"
        >
            <div class="border-b border-ws-light-border pb-3.5 dark:border-ws-border">
                <h2 id="tiket-terkirim-heading" class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    Ticket yang Anda Ajukan
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                    Pantau status persetujuan Kepala Staff IT dan progres pengerjaan ticket Anda.
                </p>
            </div>

            @if ($myTickets->isEmpty())
                <div class="mt-5 rounded-ws-lg border border-ws-light-border bg-ws-light-canvas p-6 text-center dark:border-ws-border dark:bg-ws-canvas/60">
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Anda belum mengajukan ticket.
                    </p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        Isi formulir di samping lalu tekan Kirim Ticket untuk mengajukan permintaan pertama Anda.
                    </p>
                </div>
            @else
                <div class="mt-4 divide-y divide-ws-light-border rounded-ws-lg border border-ws-light-border dark:divide-ws-border dark:border-ws-border">
                    @foreach ($myTickets as $ticket)
                        <article class="btn-interactive p-4 hover:bg-ws-light-hover/70 dark:bg-ws-surface dark:hover:bg-ws-hover">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                    #{{ $ticket->ticket_code }}
                                </span>

                                @if ($ticket->isPendingApproval())
                                    <span class="rounded-sm border border-sky-600/50 bg-sky-50 px-2 py-0.5 text-xs font-semibold text-sky-900 dark:border-sky-400/60 dark:bg-sky-950/60 dark:text-sky-200">
                                        Sedang Diajukan kepada Kepala Staff IT
                                    </span>
                                @elseif ($ticket->isApprovedByItHead())
                                    <span class="rounded-sm border border-indigo-600/50 bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-900 dark:border-indigo-400/60 dark:bg-indigo-950/60 dark:text-indigo-200">
                                        Sedang Diajukan kepada Kepala KSR
                                    </span>
                                @elseif ($ticket->isRejectedByItHead() || $ticket->status === \App\Http\Controllers\Dewan\TicketManagementController::STATUS_REJECTED_KSR)
                                    <span class="rounded-sm border border-rose-600/50 bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-900 dark:border-rose-500/60 dark:bg-rose-950/60 dark:text-rose-200">
                                        Ditolak
                                    </span>
                                @elseif ($ticket->isInProgress())
                                    <span class="rounded-sm border border-amber-600/50 bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-900 dark:border-amber-500/60 dark:bg-amber-950/60 dark:text-amber-200">
                                        In Progress
                                    </span>
                                @else
                                    <span class="rounded-sm border border-emerald-600/50 bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                                        Selesai
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-1.5 break-words text-sm font-semibold text-ink dark:text-white">
                                {{ $ticket->title }}
                            </h3>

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

                            <div class="mt-3 flex flex-wrap items-center gap-2.5 border-t border-line pt-3 dark:border-slate-700">
                                <a
                                    href="{{ route('staff.tickets.show', $ticket) }}"
                                    class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-xs font-semibold text-ink hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-700"
                                >
                                    Lihat Detail
                                </a>

                                @if ($ticket->isInProgress())
                                    <x-complete-ticket-modal
                                        :ticket="$ticket"
                                        :action="route('staff.tickets.complete', $ticket)"
                                        :modal-name="'confirm-complete-staff-ticket-'.$ticket->id"
                                    />
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
