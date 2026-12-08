<x-app-layout title="Detail History Ticket">
    <x-slot name="header">
        <x-page-banner
            :title="'Detail Ticket: '.$ticket->ticket_code"
            subtitle="Informasi lengkap riwayat ticket dari pengajuan hingga status terkini."
            badge="History Ticket"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dewan.history.index') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Kembali ke History Ticket
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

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

    <section aria-labelledby="dewan-history-detail-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
            <h2 id="dewan-history-detail-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                {{ $ticket->title }}
            </h2>
            <span class="inline-flex rounded-sm border border-slate-400 bg-subtle px-3 py-1 text-xs font-semibold text-ink dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200">
                {{ $statusLabel }}
            </span>
        </div>

        <dl class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Kode Ticket</dt>
                <dd class="mt-1 text-base font-semibold text-ink dark:text-white">{{ $ticket->ticket_code }}</dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Pemohon</dt>
                <dd class="mt-1 text-base font-semibold text-ink dark:text-white">{{ $ticket->user?->name ?? 'Tidak tercatat' }}</dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Kategori Ticket</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">{{ $ticket->service_category ?: 'Umum' }}</dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Aplikasi Terkait</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">{{ $ticket->resolvedApplicationName() ?? 'Tidak tercatat' }}</dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Dibuat Pada</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                    {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Estimasi, Urgensi &amp; Complexity</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                    {{ $ticket->estimated_duration ?: 'Belum ditentukan' }}
                    @if ($ticket->urgency)
                        · {{ $ticket->urgencyLabel() }}
                    @endif
                    @if ($ticket->complexity)
                        · {{ $ticket->complexityLabel() }}
                    @endif
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Keputusan Kepala KSR</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                    {{ $ticket->dewan_approved_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Belum disetujui' }}
                </dd>
            </div>

            @if ($ticket->rejection_reason)
                <div class="rounded-md border border-rose-300 bg-rose-50 p-4 md:col-span-2 dark:border-rose-800 dark:bg-rose-950/40">
                    <dt class="text-xs font-semibold text-rose-900 dark:text-rose-200">Catatan Penolakan</dt>
                    <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-rose-900 dark:text-rose-100">
                        {{ $ticket->rejection_reason }}
                    </dd>
                </div>
            @endif

            <div class="rounded-md border border-line bg-subtle p-4 md:col-span-2 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Catatan Progres</dt>
                <dd class="mt-1 text-sm leading-relaxed text-ink dark:text-slate-100">
                    {{ $ticket->progress_note ?: 'Belum ada catatan progres.' }}
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 md:col-span-2 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Deskripsi Ticket</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-ink dark:text-slate-100">
                    {{ $ticket->description ?: 'Tidak ada deskripsi tambahan.' }}
                </dd>
            </div>

            @if ($ticket->completion_comment)
                <div class="rounded-md border border-emerald-300 bg-emerald-50 p-4 md:col-span-2 dark:border-emerald-800 dark:bg-emerald-950/40">
                    <dt class="text-xs font-semibold text-emerald-900 dark:text-emerald-200">Komentar Penyelesaian</dt>
                    <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-emerald-950 dark:text-emerald-100">
                        {{ $ticket->completion_comment }}
                    </dd>
                </div>
            @endif
        </dl>
    </section>
</x-app-layout>
