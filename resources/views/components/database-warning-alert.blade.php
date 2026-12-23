@php
    $dbWarning = session('db_warning');
@endphp

@if (is_array($dbWarning) && ! empty($dbWarning['message']))
    <div
        role="alert"
        data-database-warning-banner="{{ $dbWarning['code'] ?? 'DB-WARNING' }}"
        {{ $attributes->merge(['class' => 'rounded-xl border border-amber-700 bg-amber-50 p-4 text-amber-950 dark:border-amber-400 dark:bg-amber-950/75 dark:text-amber-100']) }}
    >
        <div class="flex items-start gap-3">
            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-amber-700 dark:text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
            </svg>

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm font-semibold">
                        {{ $dbWarning['title'] ?? 'Peringatan Database' }}
                    </p>
                    @if (! empty($dbWarning['code']))
                        <span class="font-mono text-[11px] font-medium opacity-85">
                            Ref: {{ $dbWarning['code'] }}
                        </span>
                    @endif
                </div>
                <p class="mt-1 text-xs leading-relaxed sm:text-sm">
                    {{ $dbWarning['message'] }}
                </p>
            </div>
        </div>
    </div>
@elseif (is_string($dbWarning) && $dbWarning !== '')
    <div
        role="alert"
        data-database-warning-banner="DB-WARNING"
        {{ $attributes->merge(['class' => 'rounded-xl border border-amber-700 bg-amber-50 p-4 text-sm font-medium text-amber-950 dark:border-amber-400 dark:bg-amber-950/75 dark:text-amber-100']) }}
    >
        {{ $dbWarning }}
    </div>
@endif
