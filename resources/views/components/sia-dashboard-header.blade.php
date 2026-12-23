@props([
    'title',
    'subtitle' => null,
    'periodTitle' => null,
    'periodSubtitle' => 'Portal Ticketing ERP',
])

@php
    $resolvedPeriodTitle = $periodTitle ?: now()->locale('id')->translatedFormat('d F Y');
@endphp

<header class="border-b-2 border-mnc-navy pb-5 dark:border-sky-400/70">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-xl font-medium tracking-tight text-slate-800 sm:text-2xl lg:text-[28px] lg:leading-tight dark:text-slate-100">
                {{ $title }}
            </h1>
            @if ($subtitle)
                <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-300">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        <div class="flex shrink-0 items-center gap-3 self-start sm:self-end sm:text-right">
            @isset($actions)
                <div class="flex items-center gap-2">
                    {{ $actions }}
                </div>
            @endisset

            <div class="flex items-center gap-2.5 sm:justify-end">
                <span
                    aria-hidden="true"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 dark:bg-sky-950/70 dark:text-sky-300"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4.5" width="18" height="16.5" rx="2.5" />
                        <path stroke-linecap="round" d="M8 2.5v4M16 2.5v4M3 9.5h18" />
                        <path stroke-linecap="round" d="M8 13.5h3M13 13.5h3M8 17h3" />
                    </svg>
                </span>
                <div class="text-left sm:text-right">
                    <p class="text-base font-semibold leading-tight text-slate-900 sm:text-lg dark:text-slate-100">
                        {{ $resolvedPeriodTitle }}
                    </p>
                    <p class="text-xs font-medium text-slate-600 sm:text-[13px] dark:text-slate-400">
                        {{ $periodSubtitle }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</header>
