@props([
    'ticket',
    'approveAction',
    'rejectAction',
    'idPrefix' => 'approval',
    'redirectTo' => null,
])

<div class="mt-4 grid grid-cols-1 items-stretch gap-4 border-t border-ws-light-border pt-4 lg:grid-cols-12 dark:border-ws-border">
    {{-- Form Setujui Permintaan: Estimasi + Urgensi + Level Complexity --}}
    <form
        method="POST"
        action="{{ $approveAction }}"
        class="flex h-full flex-col justify-between gap-4 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 lg:col-span-7 dark:border-ws-border dark:bg-ws-surface"
    >
        @csrf
        @method('PATCH')
        @if ($redirectTo)
            <input type="hidden" name="redirect_to" value="{{ $redirectTo }}">
        @endif

        <div class="space-y-3.5">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-800 dark:text-emerald-300">
                Setujui Permintaan (Lanjut ke Persetujuan Kepala KSR)
            </p>

            @php
                $initialEstimatedDays = preg_replace('/\D+/', '', (string) old('estimated_duration', ''));
            @endphp

            <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-2">
                <div class="flex h-full flex-col justify-between sm:col-span-2">
                    <label
                        for="{{ $idPrefix }}_estimated_duration_{{ $ticket->id }}"
                        class="block text-xs font-semibold text-slate-800 dark:text-slate-200"
                    >
                        Estimasi Pengerjaan <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
                    </label>
                    <div
                        x-data="{
                            days: @js($initialEstimatedDays),
                            sanitize(raw) {
                                const digits = String(raw ?? '').replace(/[^0-9]/g, '');
                                if (digits === '' || parseInt(digits, 10) === 0) {
                                    this.days = '';
                                    return;
                                }
                                this.days = String(Math.min(365, parseInt(digits, 10)));
                            },
                            increment() {
                                const current = parseInt(this.days, 10);
                                this.days = String(Number.isNaN(current) ? 1 : Math.min(365, current + 1));
                            },
                            decrement() {
                                const current = parseInt(this.days, 10);
                                this.days = String(Number.isNaN(current) || current <= 1 ? 1 : current - 1);
                            }
                        }"
                        class="mt-1.5 flex items-center gap-1.5"
                    >
                        <div class="flex h-11 min-w-0 flex-1 items-stretch overflow-hidden rounded-xl border border-[#758AA9] bg-white focus-within:border-mnc-blue focus-within:ring-2 focus-within:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:focus-within:border-sky-400 dark:focus-within:ring-sky-400/30">
                            <input
                                id="{{ $idPrefix }}_estimated_duration_{{ $ticket->id }}"
                                name="estimated_duration"
                                type="number"
                                inputmode="numeric"
                                min="1"
                                max="365"
                                step="1"
                                x-model="days"
                                value="{{ $initialEstimatedDays }}"
                                required
                                placeholder="Contoh: 3"
                                aria-describedby="{{ $idPrefix }}_estimated_duration_unit_{{ $ticket->id }}"
                                x-on:keydown="if (['e', 'E', '+', '-', '.', ','].includes($event.key)) { $event.preventDefault(); }"
                                x-on:input="sanitize($el.value)"
                                class="no-native-spinner block h-full min-w-0 flex-1 border-0 bg-transparent px-3 py-2 font-mono text-xs tabular-nums text-slate-900 placeholder:font-sans placeholder:text-slate-500 focus:outline-none focus:ring-0 dark:text-slate-100 dark:placeholder:text-slate-400"
                            />
                            <span
                                id="{{ $idPrefix }}_estimated_duration_unit_{{ $ticket->id }}"
                                class="inline-flex shrink-0 select-none items-center border-l border-[#C9DAF5] bg-ws-light-canvas px-3 text-xs font-semibold text-mnc-navy dark:border-[#243B64] dark:bg-ws-surface dark:text-sky-300"
                            >
                                hari
                            </span>
                        </div>

                        <div class="flex shrink-0 items-center gap-1.5" role="group" aria-label="Pengatur jumlah hari pengerjaan">
                            <button
                                type="button"
                                data-duration-stepper="decrement"
                                x-on:click="decrement()"
                                x-bind:disabled="days !== '' && parseInt(days, 10) <= 1"
                                aria-controls="{{ $idPrefix }}_estimated_duration_{{ $ticket->id }}"
                                aria-label="Kurangi jumlah hari pengerjaan"
                                title="Kurangi 1 hari"
                                class="btn-interactive inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#758AA9] bg-white text-slate-800 hover:border-mnc-blue hover:bg-ws-light-hover hover:text-mnc-navy active:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue disabled:opacity-45 disabled:hover:border-[#758AA9] disabled:hover:bg-white dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:hover:border-sky-400 dark:hover:bg-ws-hover dark:hover:text-sky-300 dark:active:bg-slate-800 dark:focus-visible:ring-sky-400"
                            >
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" d="M5 12h14" />
                                </svg>
                            </button>

                            <button
                                type="button"
                                data-duration-stepper="increment"
                                x-on:click="increment()"
                                x-bind:disabled="days !== '' && parseInt(days, 10) >= 365"
                                aria-controls="{{ $idPrefix }}_estimated_duration_{{ $ticket->id }}"
                                aria-label="Tambah jumlah hari pengerjaan"
                                title="Tambah 1 hari"
                                class="btn-interactive inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#758AA9] bg-white text-slate-800 hover:border-mnc-blue hover:bg-ws-light-hover hover:text-mnc-navy active:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue disabled:opacity-45 disabled:hover:border-[#758AA9] disabled:hover:bg-white dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:hover:border-sky-400 dark:hover:bg-ws-hover dark:hover:text-sky-300 dark:active:bg-slate-800 dark:focus-visible:ring-sky-400"
                            >
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex h-full flex-col justify-between">
                    <label
                        for="{{ $idPrefix }}_urgency_{{ $ticket->id }}"
                        class="block text-xs font-semibold text-slate-800 dark:text-slate-200"
                    >
                        Status Urgensi <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
                    </label>
                    <select
                        id="{{ $idPrefix }}_urgency_{{ $ticket->id }}"
                        name="urgency"
                        required
                        class="mt-1.5 block h-11 w-full rounded-xl border border-[#758AA9] bg-white px-3 py-2 text-xs text-slate-900 focus:border-mnc-blue focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                    >
                        <option value="">Pilih urgensi...</option>
                        <option value="{{ \App\Models\Ticket::URGENCY_URGEN }}" @selected(old('urgency') === \App\Models\Ticket::URGENCY_URGEN)>Urgen</option>
                        <option value="{{ \App\Models\Ticket::URGENCY_NON_URGEN }}" @selected(old('urgency') === \App\Models\Ticket::URGENCY_NON_URGEN)>Non Urgen</option>
                    </select>
                </div>

                <div class="flex h-full flex-col justify-between">
                    <label
                        for="{{ $idPrefix }}_complexity_{{ $ticket->id }}"
                        class="block text-xs font-semibold text-slate-800 dark:text-slate-200"
                    >
                        Level Complexity <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
                    </label>
                    <select
                        id="{{ $idPrefix }}_complexity_{{ $ticket->id }}"
                        name="complexity"
                        required
                        class="mt-1.5 block h-11 w-full rounded-xl border border-[#758AA9] bg-white px-3 py-2 text-xs text-slate-900 focus:border-mnc-blue focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                    >
                        <option value="">Pilih level complexity...</option>
                        <option value="{{ \App\Models\Ticket::COMPLEXITY_EASY }}" @selected(old('complexity') === \App\Models\Ticket::COMPLEXITY_EASY)>Easy</option>
                        <option value="{{ \App\Models\Ticket::COMPLEXITY_MEDIUM }}" @selected(old('complexity') === \App\Models\Ticket::COMPLEXITY_MEDIUM)>Medium</option>
                        <option value="{{ \App\Models\Ticket::COMPLEXITY_COMPLEX }}" @selected(old('complexity') === \App\Models\Ticket::COMPLEXITY_COMPLEX)>Complex</option>
                    </select>
                </div>
            </div>

            <div>
                <label
                    for="{{ $idPrefix }}_approval_comment_{{ $ticket->id }}"
                    class="block text-xs font-semibold text-slate-800 dark:text-slate-200"
                >
                    Komentar Persetujuan <span class="font-normal text-slate-600 dark:text-slate-400">(Opsional)</span>
                </label>
                <textarea
                    id="{{ $idPrefix }}_approval_comment_{{ $ticket->id }}"
                    name="approval_comment"
                    rows="2"
                    maxlength="1000"
                    placeholder="Tambahkan catatan teknis atau arahan persetujuan jika diperlukan..."
                    class="mt-1.5 block w-full rounded-xl border border-[#758AA9] bg-white px-3 py-2 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                >{{ old('approval_comment') }}</textarea>
            </div>
        </div>

        <button
            type="submit"
            class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400"
        >
            Setujui &amp; Lanjut ke Kepala KSR
        </button>
    </form>

    {{-- Form Tolak Permintaan --}}
    <form
        method="POST"
        action="{{ $rejectAction }}"
        class="flex h-full flex-col justify-between gap-4 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 lg:col-span-5 dark:border-ws-border dark:bg-ws-surface"
    >
        @csrf
        @method('PATCH')
        @if ($redirectTo)
            <input type="hidden" name="redirect_to" value="{{ $redirectTo }}">
        @endif

        <div class="space-y-3.5">
            <p class="text-xs font-semibold uppercase tracking-wider text-rose-800 dark:text-rose-300">
                Tolak Permintaan
            </p>

            <div class="flex flex-col">
                <label
                    for="{{ $idPrefix }}_rejection_reason_{{ $ticket->id }}"
                    class="block text-xs font-semibold text-slate-800 dark:text-slate-200"
                >
                    Alasan Penolakan <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
                </label>
                <input
                    id="{{ $idPrefix }}_rejection_reason_{{ $ticket->id }}"
                    name="rejection_reason"
                    type="text"
                    value="{{ old('rejection_reason') }}"
                    required
                    placeholder="Tuliskan alasan penolakan permintaan ini..."
                    class="mt-1.5 block h-11 w-full rounded-xl border border-[#758AA9] bg-white px-3 py-2 text-xs text-slate-900 placeholder:text-slate-500 focus:border-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-700/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-rose-400 dark:focus:ring-rose-400/30"
                />
            </div>
        </div>

        <button
            type="submit"
            class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
        >
            Tolak Permintaan
        </button>
    </form>
</div>
