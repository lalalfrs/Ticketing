@props([
    'ticket',
    'action',
    'modalName',
    'triggerLabel' => 'Tandai Selesai',
    'triggerClass' => 'btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400',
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
    <form method="POST" action="{{ $action }}" class="p-6 dark:bg-slate-900">
        @csrf
        @method('PATCH')
        @if ($redirectTo)
            <input type="hidden" name="redirect_to" value="{{ $redirectTo }}">
        @endif

        <h2 class="text-lg font-semibold text-ink dark:text-white">
            Konfirmasi Penyelesaian Ticket
        </h2>

        <p class="mt-2 text-sm text-ink-secondary dark:text-slate-300">
            Apakah ticket <span class="font-semibold text-ink dark:text-white">{{ $ticket->ticket_code }} ({{ $ticket->title }})</span> sudah selesai ditangani? Tambahkan komentar penyelesaian sebelum menutup ticket ini.
        </p>

        <div class="mt-4">
            <label
                for="completion_comment_{{ $modalName }}"
                class="block text-sm font-semibold text-ink dark:text-slate-100"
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
                class="mt-1.5 block w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-slate-500 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
            >{{ old('completion_comment') }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('completion_comment')" />
        </div>

        <div class="mt-6 flex flex-wrap justify-end gap-3">
            <button
                type="button"
                x-on:click="$dispatch('close')"
                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
            >
                Batal
            </button>

            <button
                type="submit"
                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400"
            >
                Ya, Tandai Selesai
            </button>
        </div>
    </form>
</x-modal>
