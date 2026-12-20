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

            <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-3">
                <div class="flex h-full flex-col justify-between">
                    <label
                        for="{{ $idPrefix }}_estimated_duration_{{ $ticket->id }}"
                        class="block text-xs font-semibold text-slate-800 dark:text-slate-200"
                    >
                        Estimasi Pengerjaan <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="{{ $idPrefix }}_estimated_duration_{{ $ticket->id }}"
                        name="estimated_duration"
                        type="text"
                        value="{{ old('estimated_duration') }}"
                        required
                        placeholder="Contoh: 2 hari kerja"
                        class="mt-1.5 block h-[42px] w-full rounded-xl border border-[#758AA9] bg-white px-3 py-2 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                    />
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
                        class="mt-1.5 block h-[42px] w-full rounded-xl border border-[#758AA9] bg-white px-3 py-2 text-xs text-slate-900 focus:border-mnc-blue focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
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
                        class="mt-1.5 block h-[42px] w-full rounded-xl border border-[#758AA9] bg-white px-3 py-2 text-xs text-slate-900 focus:border-mnc-blue focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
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
                    class="mt-1.5 block h-[42px] w-full rounded-xl border border-[#758AA9] bg-white px-3 py-2 text-xs text-slate-900 placeholder:text-slate-500 focus:border-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-700/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-rose-400 dark:focus:ring-rose-400/30"
                />
            </div>
        </div>

        <button
            type="submit"
            class="btn-interactive inline-flex h-[42px] w-full items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
        >
            Tolak Permintaan
        </button>
    </form>
</div>
