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
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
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

    <section aria-labelledby="permintaan-persetujuan-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-line pb-4 dark:border-slate-800">
            <h2 id="permintaan-persetujuan-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                Daftar Permintaan Menunggu Persetujuan Kepala Staff IT
            </h2>
        </div>

        @if ($pendingTickets->isEmpty())
            <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                <p class="text-sm font-medium text-ink dark:text-slate-100">
                    Tidak ada permintaan ticket yang menunggu persetujuan saat ini.
                </p>
            </div>
        @else
            <div class="mt-5 space-y-6">
                @foreach ($pendingTickets as $ticket)
                    <article class="rounded-md border border-line bg-subtle p-4 md:p-6 dark:border-slate-700 dark:bg-slate-800/70">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                    {{ $ticket->ticket_code }}
                                </span>
                                @if ($ticket->service_category)
                                    <span class="rounded-sm border border-primary/30 bg-primary-soft px-2 py-0.5 text-xs font-medium text-primary dark:border-sky-400/40 dark:bg-slate-700 dark:text-sky-300">
                                        {{ $ticket->service_category }}
                                    </span>
                                @endif
                                @if ($ticket->resolvedApplicationName())
                                    <span class="rounded-sm border border-slate-400/70 bg-white px-2 py-0.5 text-xs font-semibold text-ink dark:border-slate-500 dark:bg-slate-900 dark:text-slate-100">
                                        Aplikasi: {{ $ticket->resolvedApplicationName() }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="break-words text-base font-semibold text-ink md:text-lg dark:text-white">
                                {{ $ticket->title }}
                            </h3>

                            <p class="text-xs text-slate-600 dark:text-slate-300">
                                Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }} · Diajukan {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                            </p>

                            @if ($ticket->description)
                                <p class="pt-1 text-sm leading-relaxed text-ink-secondary dark:text-slate-200">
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
