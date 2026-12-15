<x-app-layout title="Persetujuan Permintaan">
    <x-slot name="header">
        <x-page-banner
            title="Persetujuan Permintaan"
            subtitle="Tentukan persetujuan ticket dengan menetapkan estimasi pengerjaan, urgensi, dan level complexity, atau tolak disertai alasan."
            badge="Kepala Staff IT"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('it-head.tickets.index') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                >
                    Lihat Manajemen Ticket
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

    @if ($errors->any())
        <div
            role="alert"
            class="mb-5 rounded-xl border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ $errors->first() }}
        </div>
    @endif

    <section
        aria-labelledby="permintaan-persetujuan-heading"
        class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
    >
        <div class="flex items-center gap-2.5">
            <h2 id="permintaan-persetujuan-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                Daftar Permintaan Menunggu Persetujuan Kepala Staff IT
            </h2>
            <span class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300">
                {{ $pendingTickets->count() }}
            </span>
        </div>

        @if ($pendingTickets->isEmpty())
            <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                    Tidak ada permintaan ticket yang menunggu persetujuan saat ini.
                </p>
            </div>
        @else
            <div class="mt-4 space-y-4">
                @foreach ($pendingTickets as $ticket)
                    <article class="rounded-xl border border-[#D6E2F5] bg-white p-5 dark:border-[#22365A] dark:bg-[#0B1325]">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                    {{ $ticket->ticket_code }}
                                </span>
                                @if ($ticket->service_category)
                                    <span class="rounded-full border border-ws-light-border bg-ws-light-canvas px-2.5 py-0.5 text-[11px] font-semibold text-mnc-navy dark:border-ws-border dark:bg-ws-surface dark:text-sky-300">
                                        {{ $ticket->service_category }}
                                    </span>
                                @endif
                                @if ($ticket->resolvedApplicationName())
                                    <span class="rounded-full border border-ws-light-border bg-white px-2.5 py-0.5 text-[11px] font-semibold text-slate-700 dark:border-ws-border dark:bg-ws-canvas dark:text-slate-200">
                                        Aplikasi: {{ $ticket->resolvedApplicationName() }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="break-words text-base font-semibold text-slate-900 dark:text-slate-100">
                                {{ $ticket->title }}
                            </h3>

                            <p class="text-xs text-slate-600 dark:text-slate-400">
                                Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }} · Diajukan {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                            </p>

                            @if ($ticket->description)
                                <p class="pt-1 text-sm leading-relaxed text-slate-700 dark:text-slate-200">
                                    {{ $ticket->description }}
                                </p>
                            @endif
                        </div>

                        <x-it-head-approval-forms
                            :ticket="$ticket"
                            :approve-action="route('it-head.approvals.approve', $ticket)"
                            :reject-action="route('it-head.approvals.reject', $ticket)"
                            id-prefix="approval"
                        />
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
