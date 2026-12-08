<x-app-layout title="Persetujuan Permintaan Kepala KSR">
    <x-slot name="header">
        <x-page-banner
            title="Persetujuan Permintaan"
            subtitle="Tinjau permintaan ticket dari Kepala Staff IT, lalu putuskan apakah Kepala KSR menyetujui (Ticket in progress) atau menolak (Ticket rejected by Kepala KSR)."
            badge="Kepala KSR"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dewan.tickets.index') }}"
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

    <section aria-labelledby="dewan-persetujuan-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-line pb-4 dark:border-slate-800">
            <h2 id="dewan-persetujuan-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                Permintaan Menunggu Persetujuan Kepala KSR
            </h2>
            <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                Apakah Kepala KSR menyetujui permintaan ticket berikut?
            </p>
        </div>

        @if ($pendingTickets->isEmpty())
            <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                <p class="text-sm font-medium text-ink dark:text-slate-100">
                    Tidak ada permintaan ticket yang menunggu persetujuan Kepala KSR saat ini.
                </p>
                <p class="mt-1 text-xs text-ink-muted dark:text-slate-300">
                    Buka halaman Manajemen Ticket atau History Ticket untuk memeriksa ticket yang sudah diproses.
                </p>
            </div>
        @else
            <div class="mt-5 space-y-6">
                @foreach ($pendingTickets as $ticket)
                    @php
                        $isHighlighted = ($highlightedTicketId ?? 0) === $ticket->id;
                    @endphp

                    <article class="rounded-md p-4 md:p-6 {{ $isHighlighted ? 'border-2 border-amber-500 bg-amber-50/40 dark:border-amber-400 dark:bg-slate-800' : 'border border-line bg-subtle dark:border-slate-700 dark:bg-slate-800/70' }}">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                    {{ $ticket->ticket_code }}
                                </span>
                                @if ($isHighlighted)
                                    <span class="rounded-sm bg-amber-400 px-2 py-0.5 text-xs font-semibold text-slate-950">
                                        Perlu Tindak Lanjut
                                    </span>
                                @endif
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
                                Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                                @if ($ticket->estimated_duration)
                                    · Estimasi: {{ $ticket->estimated_duration }}
                                @endif
                                @if ($ticket->urgency)
                                    · Urgensi: {{ $ticket->urgencyLabel() }}
                                @endif
                                @if ($ticket->complexity)
                                    · Complexity: {{ $ticket->complexityLabel() }}
                                @endif
                            </p>

                            @if ($ticket->description)
                                <p class="pt-1 text-sm leading-relaxed text-ink-secondary dark:text-slate-200">
                                    {{ $ticket->description }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-4 border-t border-line pt-5 lg:grid-cols-12 dark:border-slate-700">
                            {{-- Ya: Disetujui Kepala KSR -> Tiket in progress --}}
                            <div class="flex flex-col justify-between rounded-md border border-line bg-white p-4 lg:col-span-5 dark:border-slate-700 dark:bg-slate-900">
                                <div>
                                    <p class="text-sm font-semibold text-emerald-800 dark:text-emerald-300">
                                        Ya, Setujui Permintaan
                                    </p>
                                    <p class="mt-1 text-xs text-ink-secondary dark:text-slate-300">
                                        Ticket akan berstatus <strong>Ticket in progress</strong> dan siap dikerjakan.
                                    </p>
                                </div>

                                <form method="POST" action="{{ route('dewan.approvals.approve', $ticket) }}" class="mt-4">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400"
                                    >
                                        Ya, Setujui (Ticket in progress)
                                    </button>
                                </form>
                            </div>

                            {{-- Tidak: Ditolak Kepala KSR -> Tiket rejected by kepala ksr --}}
                            <form
                                method="POST"
                                action="{{ route('dewan.approvals.reject', $ticket) }}"
                                class="flex flex-col justify-between rounded-md border border-line bg-white p-4 lg:col-span-7 dark:border-slate-700 dark:bg-slate-900"
                            >
                                @csrf
                                @method('PATCH')

                                <div>
                                    <p class="text-sm font-semibold text-rose-800 dark:text-rose-300">
                                        Tidak, Tolak Permintaan
                                    </p>
                                    <label for="dewan_rejection_reason_{{ $ticket->id }}" class="mt-2 block text-xs font-semibold text-ink dark:text-slate-200">
                                        Catatan Alasan Penolakan (Opsional)
                                    </label>
                                    <textarea
                                        id="dewan_rejection_reason_{{ $ticket->id }}"
                                        name="rejection_reason"
                                        rows="2"
                                        placeholder="Tuliskan alasan penolakan Kepala KSR jika diperlukan..."
                                        class="mt-1.5 block w-full rounded-sm border border-slate-500 bg-white px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white"
                                    ></textarea>
                                </div>

                                <button
                                    type="submit"
                                    class="btn-interactive mt-3 inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-rose-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                >
                                    Tidak, Tolak (Rejected by Kepala KSR)
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
