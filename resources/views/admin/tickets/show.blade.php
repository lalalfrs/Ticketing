<x-app-layout title="Detail Ticket">
    <x-slot name="header">
        <x-page-banner
            :title="'Detail Ticket '.$ticket->ticket_code"
            subtitle="Rincian lengkap ticket yang telah berstatus selesai."
            badge="Status: Selesai"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('admin.tickets.tracking') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Kembali ke Ticket Tracking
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

    <section aria-labelledby="rincian-tiket-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
            <h2 id="rincian-tiket-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                {{ $ticket->title }}
            </h2>
            <span class="inline-flex items-center rounded-sm border border-emerald-600/50 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                Status: Selesai
            </span>
        </div>

        <dl class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Kode Ticket</dt>
                <dd class="mt-1 text-base font-semibold text-ink dark:text-white">{{ $ticket->ticket_code }}</dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Pembuat Ticket</dt>
                <dd class="mt-1 text-base font-semibold text-ink dark:text-white">
                    {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                    @if ($ticket->user?->username)
                        <span class="text-sm font-normal text-slate-600 dark:text-slate-300">({{ $ticket->user->username }})</span>
                    @endif
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Kategori Ticket</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                    {{ $ticket->service_category ?: 'Umum' }}
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Aplikasi Terkait</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                    {{ $ticket->resolvedApplicationName() ?? 'Tidak tercatat' }}
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Tanggal Dibuat</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                    {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Tanggal Selesai</dt>
                <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                    {{ $ticket->completed_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 md:col-span-2 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Deskripsi Ticket</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-ink dark:text-slate-100">
                    {{ $ticket->description ?: 'Tidak ada deskripsi tambahan.' }}
                </dd>
            </div>

            <div class="rounded-md border border-line bg-subtle p-4 md:col-span-2 dark:border-slate-700 dark:bg-slate-800/70">
                <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">Catatan Progres Terakhir</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-ink dark:text-slate-100">
                    {{ $ticket->progress_note ?: 'Tidak ada catatan progres.' }}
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
