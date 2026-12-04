<x-app-layout title="Tiket Direject Kepala KSR">
    <x-slot name="header">
        <x-page-banner
            :title="'Tiket Direject: '.$ticket->ticket_code"
            subtitle="Detail tiket yang tidak disetujui (Tiket rejected by kepala ksr)."
            badge="Tiket rejected by kepala ksr"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dewan.tickets.index', ['filter' => 'direject']) }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Kembali ke Manajemen Tiket
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    @if (session('status'))
        <div
            role="status"
            aria-live="polite"
            class="mb-6 rounded-md border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ session('status') }}
        </div>
    @endif

    <section aria-labelledby="dewan-detail-reject-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
            <h2 id="dewan-detail-reject-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                {{ $ticket->title }}
            </h2>
            <span class="inline-flex rounded-sm border border-rose-600/50 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-900 dark:border-rose-500/60 dark:bg-rose-950/60 dark:text-rose-200">
                Tiket rejected by kepala ksr
            </span>
        </div>

        <dl class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Kode Tiket</dt>
                <dd class="mt-1 text-base font-semibold text-ink dark:text-white">{{ $ticket->ticket_code }}</dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Pemohon</dt>
                <dd class="mt-1 text-base font-semibold text-ink dark:text-white">{{ $ticket->user?->name ?? 'Tidak tercatat' }}</dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Layanan</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">{{ $ticket->service_category ?: 'Umum' }}</dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Terakhir Diperbarui</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                    {{ $ticket->updated_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                </dd>
            </div>

            <div class="rounded-md border border-rose-300 bg-rose-50 p-4 md:col-span-2 dark:border-rose-800 dark:bg-rose-950/40">
                <dt class="text-xs font-semibold text-rose-900 dark:text-rose-200">Alasan Penolakan Kepala KSR (Dewan)</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-rose-900 dark:text-rose-100">
                    {{ $ticket->rejection_reason ?: 'Tiket tidak disetujui oleh Kepala KSR (Dewan).' }}
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 md:col-span-2 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Deskripsi Tiket</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-ink dark:text-slate-100">
                    {{ $ticket->description ?: 'Tidak ada deskripsi tambahan.' }}
                </dd>
            </div>
        </dl>
    </section>
</x-app-layout>
