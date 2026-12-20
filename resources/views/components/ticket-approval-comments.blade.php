@props(['ticket'])

@if (filled($ticket->it_head_approval_comment) || filled($ticket->dewan_approval_comment))
    <div class="space-y-3">
        @if (filled($ticket->it_head_approval_comment))
            <div class="rounded-xl border border-sky-300 bg-sky-50 p-4 dark:border-sky-800 dark:bg-sky-950/40">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-900 dark:text-sky-300">
                    Komentar Persetujuan Kepala Staff IT
                </p>
                <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-sky-950 dark:text-sky-100">
                    {{ $ticket->it_head_approval_comment }}
                </p>
            </div>
        @endif

        @if (filled($ticket->dewan_approval_comment))
            <div class="rounded-xl border border-indigo-300 bg-indigo-50 p-4 dark:border-indigo-800 dark:bg-indigo-950/40">
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-900 dark:text-indigo-300">
                    Komentar Persetujuan Kepala KSR
                </p>
                <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-indigo-950 dark:text-indigo-100">
                    {{ $ticket->dewan_approval_comment }}
                </p>
            </div>
        @endif
    </div>
@endif
