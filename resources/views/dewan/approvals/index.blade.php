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
        aria-labelledby="dewan-persetujuan-heading"
        class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
    >
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 id="dewan-persetujuan-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                        Permintaan Menunggu Persetujuan Kepala KSR
                    </h2>
                    <span class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300">
                        {{ $pendingTickets->count() }}
                    </span>
                </div>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                    Apakah Kepala KSR menyetujui permintaan ticket berikut?
                </p>
            </div>
        </div>

        @if ($pendingTickets->isEmpty())
            <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                    Tidak ada permintaan ticket yang menunggu persetujuan Kepala KSR saat ini.
                </p>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                    Buka halaman Manajemen Ticket atau History Ticket untuk memeriksa ticket yang sudah diproses.
                </p>
            </div>
        @else
            <div class="mt-4 space-y-4">
                @foreach ($pendingTickets as $ticket)
                    @php
                        $isHighlighted = ($highlightedTicketId ?? 0) === $ticket->id;
                    @endphp

                    <article class="rounded-xl p-5 {{ $isHighlighted ? 'border-2 border-amber-500 bg-white dark:border-amber-400 dark:bg-[#0B1325]' : 'border border-[#D6E2F5] bg-white dark:border-[#22365A] dark:bg-[#0B1325]' }}">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:text-sky-300">
                                    {{ $ticket->ticket_code }}
                                </span>
                                @if ($isHighlighted)
                                    <span class="rounded-full bg-amber-400 px-2.5 py-0.5 text-[11px] font-semibold text-slate-950">
                                        Perlu Tindak Lanjut
                                    </span>
                                @endif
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
                                Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                                @if ($ticket->estimated_duration)
                                    Â· Estimasi: {{ $ticket->estimated_duration }}
                                @endif
                                @if ($ticket->urgency)
                                    Â· Urgensi: {{ $ticket->urgencyLabel() }}
                                @endif
                                @if ($ticket->complexity)
                                    Â· Complexity: {{ $ticket->complexityLabel() }}
                                @endif
                            </p>

                            @if ($ticket->description)
                                <p class="pt-1 text-sm leading-relaxed text-slate-700 dark:text-slate-200">
                                    {{ $ticket->description }}
                                </p>
                            @endif

                            @if (filled($ticket->it_head_approval_comment))
                                <div class="mt-2 rounded-xl border border-sky-300 bg-sky-50 px-3.5 py-2.5 dark:border-sky-800 dark:bg-sky-950/40">
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-sky-900 dark:text-sky-300">
                                        Komentar Persetujuan Kepala Staff IT
                                    </p>
                                    <p class="mt-1 whitespace-pre-line text-xs leading-relaxed text-sky-950 dark:text-sky-100">
                                        {{ $ticket->it_head_approval_comment }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-4 border-t border-ws-light-border pt-4 lg:grid-cols-12 dark:border-ws-border">
                            {{-- Ya: Disetujui Kepala KSR --}}
                            <form
                                method="POST"
                                action="{{ route('dewan.approvals.approve', $ticket) }}"
                                class="flex flex-col justify-between rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 lg:col-span-6 dark:border-ws-border dark:bg-ws-surface"
                            >
                                @csrf
                                @method('PATCH')

                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-800 dark:text-emerald-300">
                                        Ya, Setujui Permintaan
                                    </p>
                                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                                        Ticket akan berstatus <strong>Ticket in progress</strong> dan siap dikerjakan.
                                    </p>
                                    <label for="dewan_approval_comment_{{ $ticket->id }}" class="mt-2.5 block text-xs font-semibold text-slate-800 dark:text-slate-200">
                                        Komentar Persetujuan <span class="font-normal text-slate-600 dark:text-slate-400">(Opsional)</span>
                                    </label>
                                    <textarea
                                        id="dewan_approval_comment_{{ $ticket->id }}"
                                        name="approval_comment"
                                        rows="2"
                                        maxlength="1000"
                                        placeholder="Tambahkan catatan atau arahan persetujuan Kepala KSR jika diperlukan..."
                                        class="mt-1.5 block w-full rounded-xl border border-[#758AA9] bg-white px-3 py-2 text-xs text-slate-900 placeholder:text-slate-500 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/30"
                                    >{{ old('approval_comment') }}</textarea>
                                </div>

                                <button
                                    type="submit"
                                    class="btn-interactive mt-3 inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400"
                                >
                                    Ya, Setujui (Ticket in progress)
                                </button>
                            </form>

                            {{-- Tidak: Ditolak Kepala KSR --}}
                            <form
                                method="POST"
                                action="{{ route('dewan.approvals.reject', $ticket) }}"
                                class="flex flex-col justify-between rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 lg:col-span-6 dark:border-ws-border dark:bg-ws-surface"
                            >
                                @csrf
                                @method('PATCH')

                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-800 dark:text-rose-300">
                                        Tidak, Tolak Permintaan
                                    </p>
                                    <label for="dewan_rejection_reason_{{ $ticket->id }}" class="mt-2 block text-xs font-semibold text-slate-800 dark:text-slate-200">
                                        Catatan Alasan Penolakan (Opsional)
                                    </label>
                                    <textarea
                                        id="dewan_rejection_reason_{{ $ticket->id }}"
                                        name="rejection_reason"
                                        rows="2"
                                        placeholder="Tuliskan alasan penolakan Kepala KSR jika diperlukan..."
                                        class="mt-1.5 block w-full rounded-xl border border-[#758AA9] bg-white px-3 py-2 text-xs text-slate-900 placeholder:text-slate-500 focus:border-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-700/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-rose-400 dark:focus:ring-rose-400/30"
                                    ></textarea>
                                </div>

                                <button
                                    type="submit"
                                    class="btn-interactive mt-3 inline-flex min-h-[42px] w-full items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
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
