<x-app-layout title="Detail Tugas">
    <x-slot name="header">
        <x-page-banner
            :title="'Detail Tugas '.$ticket->ticket_code"
            subtitle="Menampilkan rincian lengkap tugas yang sedang dipantau oleh Kepala Staff IT."
            badge="Kepala Staff IT"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('it-head.monitoring.index') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Kembali ke Monitoring Tiket
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <section aria-labelledby="detail-tugas-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
            <h2 id="detail-tugas-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                {{ $ticket->title }}
            </h2>

            @if ($ticket->isCompleted())
                <span class="rounded-sm border border-emerald-600/50 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                    Tugas yang Sudah Dikerjakan
                </span>
            @elseif ($ticket->isNotStarted())
                <span class="rounded-sm border border-slate-400 bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-800 dark:border-slate-500 dark:bg-slate-700 dark:text-slate-100">
                    Tugas yang Belum Dikerjakan
                </span>
            @else
                <span class="rounded-sm border border-amber-600/50 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-900 dark:border-amber-500/60 dark:bg-amber-950/60 dark:text-amber-200">
                    Tugas yang Sedang Dikerjakan
                </span>
            @endif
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
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Kategori Layanan</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">{{ $ticket->service_category ?: 'Umum' }}</dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Disetujui Pak Dewan</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                    {{ $ticket->dewan_approved_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Sudah disetujui' }}
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 md:col-span-2 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Deskripsi Tugas</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-ink dark:text-slate-100">
                    {{ $ticket->description ?: 'Tidak ada deskripsi tambahan.' }}
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 md:col-span-2 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Catatan Progres</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-ink dark:text-slate-100">
                    {{ $ticket->progress_note ?: 'Belum ada catatan progres.' }}
                </dd>
            </div>
        </dl>
    </section>
</x-app-layout>
