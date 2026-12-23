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

    @if ($errors->has('completion_comment'))
        <div
            role="alert"
            class="mb-5 rounded-xl border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ $errors->first('completion_comment') }}
        </div>
    @endif

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12">
        {{-- Left Column: Form request untuk membuat tiket --}}
        <section
            aria-labelledby="form-tiket-heading"
            class="min-w-0 rounded-2xl border border-ws-light-border bg-white p-5 sm:p-6 xl:col-span-5 dark:border-ws-border dark:bg-ws-surface"
        >
            <div class="border-b border-ws-light-border pb-3.5 dark:border-ws-border">
                <h2 id="form-tiket-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                    Formulir Permintaan Ticket
                </h2>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                    Lengkapi rincian penambahan fitur atau pengajuan aplikasi/sistem baru yang dibutuhkan.
                </p>
            </div>

            <x-ticket-create-form
                :action="route('staff.tickets.store')"
                :categories="$categories"
                :applications="$applications"
                :selected-category="$selectedCategory"
                id-prefix="staff_ticket"
                title-placeholder="Contoh: Penambahan ekspor rekap nilai pada SIA"
                description-placeholder="Jelaskan detail penambahan fitur atau kebutuhan aplikasi/sistem baru..."
            />
        </section>

        {{-- Right Column: Contrasting Framed Panel for submitted tickets --}}
        <section
            aria-labelledby="tiket-terkirim-heading"
            class="min-w-0 rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 xl:col-span-7 dark:border-[#243B64] dark:bg-[#121F38]"
        >
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 id="tiket-terkirim-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                            Ticket yang Anda Ajukan
                        </h2>
                        <span class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300">
                            {{ $myTickets->count() }}
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                        Pantau status persetujuan Kepala Staff IT dan progres pengerjaan ticket Anda.
                    </p>
                </div>
            </div>

            @if ($myTickets->isEmpty())
                <div class="mt-5 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Anda belum mengajukan ticket.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Isi formulir di samping lalu tekan Kirim Ticket untuk mengajukan permintaan pertama Anda.
                    </p>
                </div>
            @else
                <div class="mt-4 grid grid-cols-1 gap-3.5 md:grid-cols-2">
                    @foreach ($myTickets as $ticket)
                        @php
                            $stage = $ticket->workflowStage();
                        @endphp
                        <article class="flex flex-col justify-between gap-3 rounded-xl border border-[#D6E2F5] bg-white p-4 transition-colors hover:border-mnc-blue dark:border-[#22365A] dark:bg-[#0B1325] dark:hover:border-sky-400">
                            <div class="space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                        #{{ $ticket->ticket_code }}
                                    </span>

                                    @if ($ticket->isPendingApproval())
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-sky-600/40 bg-sky-50 px-2.5 py-0.5 text-[11px] font-semibold text-sky-900 dark:border-sky-400/50 dark:bg-sky-950/60 dark:text-sky-200">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                            <span>Sedang Diajukan kepada Kepala Staff IT</span>
                                        </span>
                                    @elseif ($ticket->isApprovedByItHead())
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-indigo-600/40 bg-indigo-50 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-900 dark:border-indigo-400/50 dark:bg-indigo-950/60 dark:text-indigo-200">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-mnc-blue dark:bg-sky-400"></span>
                                            <span>Sedang Diajukan kepada Kepala KSR</span>
                                        </span>
                                    @elseif ($ticket->isRejectedByItHead() || $ticket->status === \App\Http\Controllers\Dewan\TicketManagementController::STATUS_REJECTED_KSR)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-600/40 bg-rose-50 px-2.5 py-0.5 text-[11px] font-semibold text-rose-900 dark:border-rose-500/50 dark:bg-rose-950/60 dark:text-rose-200">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                            <span>Ditolak</span>
                                        </span>
                                    @elseif ($ticket->isInProgress())
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-600/40 bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-900 dark:border-amber-500/50 dark:bg-amber-950/60 dark:text-amber-200">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            <span>In Progress</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-600/40 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-900 dark:border-emerald-500/50 dark:bg-emerald-950/60 dark:text-emerald-200">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Selesai</span>
                                        </span>
                                    @endif
                                </div>

                                <div>
                                    <h3 class="break-words text-sm font-semibold text-slate-900 dark:text-slate-100">
                                        {{ $ticket->title }}
                                    </h3>

                                    @if ($ticket->service_category || $ticket->resolvedApplicationName())
                                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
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

                                    <p class="mt-1 font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                        Diajukan {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                    </p>
                                </div>

                                <div>
                                    <div class="mb-1 flex items-center justify-between text-[11px]">
                                        <span class="font-medium text-slate-600 dark:text-slate-400">{{ $stage['step'] }}</span>
                                        <span class="font-mono tabular-nums text-slate-600 dark:text-slate-400">{{ $stage['percent'] }}%</span>
                                    </div>
                                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                                        <div class="h-full rounded-full {{ $stage['barClass'] }}" style="width: {{ $stage['percent'] }}%;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 border-t border-ws-light-border pt-3 dark:border-ws-border">
                                <a
                                    href="{{ route('staff.tickets.show', $ticket) }}"
                                    class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover"
                                >
                                    Lihat Detail
                                </a>

                                @if ($ticket->isInProgress())
                                    <x-complete-ticket-modal
                                        :ticket="$ticket"
                                        :action="route('staff.tickets.complete', $ticket)"
                                        :modal-name="'confirm-complete-staff-ticket-'.$ticket->id"
                                        trigger-class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-xl bg-emerald-700 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400"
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
