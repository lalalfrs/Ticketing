@props([
    'label',
    'value' => 0,
    'caption' => '',
    'href' => '#',
    'accent' => 'blue',
    'highlighted' => false,
    'icon' => 'ticket',
])

@php
    $palette = match ($accent) {
        'rose' => [
            'iconBg' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300',
            'link' => 'text-rose-700 dark:text-rose-300',
            'bar' => 'from-rose-500 to-pink-500',
            'hoverBorder' => 'hover:border-rose-300 dark:hover:border-rose-500/70',
            'highlightBorder' => 'border-rose-300 ring-1 ring-rose-200/70 dark:border-rose-500/70 dark:ring-rose-500/30',
        ],
        'violet' => [
            'iconBg' => 'bg-violet-50 text-violet-700 dark:bg-violet-950/60 dark:text-violet-300',
            'link' => 'text-violet-700 dark:text-violet-300',
            'bar' => 'from-violet-500 to-fuchsia-500',
            'hoverBorder' => 'hover:border-violet-300 dark:hover:border-violet-500/70',
            'highlightBorder' => 'border-violet-300 ring-1 ring-violet-200/70 dark:border-violet-500/70 dark:ring-violet-500/30',
        ],
        'emerald' => [
            'iconBg' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300',
            'link' => 'text-emerald-700 dark:text-emerald-300',
            'bar' => 'from-emerald-500 to-teal-500',
            'hoverBorder' => 'hover:border-emerald-300 dark:hover:border-emerald-500/70',
            'highlightBorder' => 'border-emerald-300 ring-1 ring-emerald-200/70 dark:border-emerald-500/70 dark:ring-emerald-500/30',
        ],
        default => [
            'iconBg' => 'bg-sky-50 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300',
            'link' => 'text-sky-700 dark:text-sky-300',
            'bar' => 'from-sky-500 to-blue-600',
            'hoverBorder' => 'hover:border-sky-300 dark:hover:border-sky-400/70',
            'highlightBorder' => 'border-sky-300 ring-1 ring-sky-200/80 dark:border-sky-400/70 dark:ring-sky-400/30',
        ],
    };

    $borderClass = $highlighted
        ? $palette['highlightBorder']
        : 'border-slate-200/90 dark:border-ws-border '.$palette['hoverBorder'];
@endphp

<a
    href="{{ $href }}"
    class="group flex min-w-0 flex-col justify-between rounded-xl border bg-white p-4 shadow-sm transition-all duration-150 ease-out hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue motion-reduce:transform-none sm:p-5 dark:bg-ws-canvas dark:focus-visible:ring-sky-400 {{ $borderClass }}"
>
    <div class="flex items-start gap-3.5">
        <div
            aria-hidden="true"
            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $palette['iconBg'] }}"
        >
            @switch($icon)
                @case('clock')
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 2" />
                    </svg>
                    @break
                @case('progress')
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3m9-9h-3M6 12H3m15.364 6.364-2.121-2.121M7.757 7.757 5.636 5.636m12.728 0-2.121 2.121M7.757 16.243l-2.121 2.121" />
                    </svg>
                    @break
                @case('check')
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>
                    @break
                @case('bell')
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0 1 18 14.158V11a6 6 0 1 0-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 1 1-6 0" />
                    </svg>
                    @break
                @case('users')
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 5 18.5V20" />
                        <circle cx="11" cy="8.5" r="3.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 20v-1.5a3.5 3.5 0 0 0-2.5-3.35M15.5 5.2a3.5 3.5 0 0 1 0 6.6" />
                    </svg>
                    @break
                @case('rejected')
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" d="m15 9-6 6m0-6 6 6" />
                    </svg>
                    @break
                @case('history')
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                        <rect x="9" y="3" width="6" height="4" rx="1" />
                        <path stroke-linecap="round" d="M9 12h6M9 16h4" />
                    </svg>
                    @break
                @default
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7Z" />
                        <path stroke-linecap="round" d="M9 9.5h6M9 14.5h4" />
                    </svg>
            @endswitch
        </div>

        <div class="min-w-0 flex-1">
            <p class="truncate text-xs font-medium text-slate-600 sm:text-[13px] dark:text-slate-300">
                {{ $label }}
            </p>
            <p class="mt-1 font-mono text-2xl font-semibold leading-none tabular-nums text-slate-900 sm:text-[32px] dark:text-slate-100">
                {{ $value }}
            </p>
            @if ($caption)
                <p class="mt-1.5 truncate text-[11px] text-slate-600 sm:text-xs dark:text-slate-400">
                    {{ $caption }}
                </p>
            @endif
        </div>
    </div>

    <div class="mt-4 border-t border-slate-100 pt-3 dark:border-ws-border">
        <div class="flex items-center justify-between gap-2 text-xs">
            <span class="font-medium text-slate-700 dark:text-slate-300">Detail</span>
            <span class="inline-flex items-center gap-1 font-semibold {{ $palette['link'] }}">
                <span>Lihat</span>
                <span aria-hidden="true" class="transition-transform duration-150 group-hover:translate-x-0.5 motion-reduce:transform-none">&rsaquo;</span>
            </span>
        </div>
        <div aria-hidden="true" class="mt-2.5 h-1 w-full rounded-full bg-gradient-to-r {{ $palette['bar'] }}"></div>
    </div>
</a>
