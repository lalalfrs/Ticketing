@props([
    'ticket',
    'action',
    'modalName',
    'triggerLabel' => 'Tandai Selesai',
    'triggerClass' => 'btn-interactive inline-flex min-h-[40px] items-center justify-center rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400',
    'redirectTo' => null,
])

<button
    type="button"
    x-data=""
    x-on:click.prevent="$dispatch('open-modal', @js($modalName))"
    class="{{ $triggerClass }}"
>
    {{ $triggerLabel }}
</button>

<x-modal :name="$modalName" focusable>
    <form method="POST" action="{{ $action }}" class="p-6 dark:bg-ws-surface">
        @csrf
        @method('PATCH')
        @if ($redirectTo)
            <input type="hidden" name="redirect_to" value="{{ $redirectTo }}">
        @endif

        <h2 class="text-base font-semibold text-mnc-navy dark:text-slate-100">
            Konfirmasi Penyelesaian Ticket
        </h2>

        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
            Apakah ticket <span class="font-semibold text-slate-900 dark:text-white">{{ $ticket->ticket_code }} ({{ $ticket->title }})</span> sudah selesai ditangani? Tambahkan komentar penyelesaian sebelum menutup ticket ini.
        </p>

        <div class="mt-4">
            <label
                for="completion_comment_{{ $modalName }}"
                class="block text-xs font-semibold text-slate-800 dark:text-slate-200"
            >
                Komentar Penyelesaian <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
            </label>
            <textarea
                id="completion_comment_{{ $modalName }}"
                name="completion_comment"
                rows="3"
                required
                maxlength="1000"
                placeholder="Tuliskan ringkasan hasil pengerjaan atau komentar penyelesaian ticket..."
                class="mt-1.5 block w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
            >{{ old('completion_comment') }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('completion_comment')" />
        </div>

        <div class="mt-6 flex flex-wrap justify-end gap-2.5">
            <button
                type="button"
                x-on:click="$dispatch('close')"
                class="btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-slate-200 dark:hover:bg-ws-hover"
            >
                Batal
            </button>

            <button
                type="submit"
                class="btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400"
            >
                Ya, Tandai Selesai
            </button>
        </div>
    </form>
</x-modal>
