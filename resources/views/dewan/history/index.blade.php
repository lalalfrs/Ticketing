<x-app-layout title="History Ticket Kepala KSR">
    <x-slot name="header">
        <x-page-banner
            title="History Ticket"
            subtitle="Menampilkan seluruh riwayat ticket yang pernah dibuat beserta akses untuk melihat detail tiap ticket."
            badge="Kepala KSR"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dewan.dashboard') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Kembali ke Dashboard
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <section aria-labelledby="dewan-history-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-line pb-4 dark:border-slate-800">
            <h2 id="dewan-history-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                Semua Ticket yang Pernah Dibuat ({{ $tickets->count() }})
            </h2>
        </div>

        @if ($tickets->isEmpty())
            <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                <p class="text-sm font-medium text-ink dark:text-slate-100">
                    Belum ada riwayat ticket yang pernah dibuat.
                </p>
                <p class="mt-1 text-xs text-ink-muted dark:text-slate-300">
                    Riwayat ticket akan tercatat secara otomatis setelah ada pengajuan ticket baru.
                </p>
            </div>
        @else
            <div class="mt-5 space-y-4">
                @foreach ($tickets as $ticket)
                    @php
                        $statusLabel = match ($ticket->status) {
                            \App\Models\Ticket::STATUS_PENDING_APPROVAL => 'Sedang Diajukan kepada Kepala Staff IT',
                            \App\Models\Ticket::STATUS_PENDING_KSR => 'Sedang Diajukan kepada Kepala KSR',
                            \App\Models\Ticket::STATUS_REJECTED_IT_HEAD => 'Rejected by Kepala Staff IT',
                            \App\Http\Controllers\Dewan\TicketManagementController::STATUS_REJECTED_KSR => 'Ticket rejected by Kepala KSR',
                            \App\Models\Ticket::STATUS_IN_PROGRESS => 'Ticket in progress',
                            \App\Models\Ticket::STATUS_SELESAI => 'Selesai',
                            default => ucfirst(str_replace('_', ' ', $ticket->status)),
                        };
                    @endphp

                    <article class="flex flex-col gap-4 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between md:p-5 dark:border-slate-700 dark:bg-slate-800/70">
                        <div class="min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold text-primary dark:text-sky-300">{{ $ticket->ticket_code }}</span>
                                <span class="rounded-sm border px-2.5 py-0.5 text-xs font-semibold {{ $ticket->workStatusBadgeClass() }}">
                                    {{ $statusLabel }}
                                </span>
                                @if ($ticket->service_category)
                                    <span class="rounded-sm border border-primary/30 bg-primary-soft px-2 py-0.5 text-xs font-medium text-primary dark:border-sky-400/40 dark:bg-slate-700 dark:text-sky-300">
                                        {{ $ticket->service_category }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="break-words text-base font-semibold text-ink dark:text-white">
                                {{ $ticket->title }}
                            </h3>

                            <p class="text-xs text-slate-600 dark:text-slate-300">
                                Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }} · Dibuat {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                            </p>

                            <p class="text-xs text-ink-secondary dark:text-slate-200">
                                <span class="font-semibold">{{ $ticket->isPendingApproval() || $ticket->isApprovedByItHead() ? 'Status pengajuan:' : 'Status pengerjaan:' }}</span>
                                {{ $ticket->progress_note ?: $ticket->workStatusLabel() }}
                            </p>
                        </div>

                        <a
                            href="{{ route('dewan.history.show', $ticket) }}"
                            class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                        >
                            Lihat Detail Ticket
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
