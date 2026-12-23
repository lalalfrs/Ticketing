@props([
    'label',
    'subtitle' => null,
    'href' => '#',
    'accent' => 'violet',
    'icon' => 'ticket',
])

@php
    $palette = match ($accent) {
        'orange' => [
            'iconBg' => 'bg-orange-50 text-orange-700 dark:bg-orange-950/60 dark:text-orange-300',
            'label' => 'text-orange-700 dark:text-orange-300',
            'hoverBorder' => 'hover:border-orange-300 dark:hover:border-orange-500/70',
        ],
        'teal' => [
            'iconBg' => 'bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300',
            'label' => 'text-teal-700 dark:text-teal-300',
            'hoverBorder' => 'hover:border-teal-300 dark:hover:border-teal-500/70',
        ],
        default => [
            'iconBg' => 'bg-violet-50 text-violet-700 dark:bg-violet-950/60 dark:text-violet-300',
            'label' => 'text-violet-700 dark:text-violet-300',
            'hoverBorder' => 'hover:border-violet-300 dark:hover:border-violet-500/70',
        ],
    };
@endphp

<a
    href="{{ $href }}"
    class="group flex min-h-[132px] flex-col items-center justify-center rounded-2xl border border-slate-200/90 bg-white px-5 py-6 text-center shadow-sm transition-all duration-150 ease-out hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue motion-reduce:transform-none sm:min-h-[148px] dark:border-ws-border dark:bg-ws-surface dark:focus-visible:ring-sky-400 {{ $palette['hoverBorder'] }}"
>
    <span
        aria-hidden="true"
        class="flex h-12 w-12 items-center justify-center rounded-xl {{ $palette['iconBg'] }}"
    >
        @switch($icon)
            @case('plus')
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="4" y="4" width="16" height="16" rx="3" />
                    <path stroke-linecap="round" d="M12 8v8M8 12h8" />
                </svg>
                @break
            @case('users')
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 5 18.5V20" />
                    <circle cx="11" cy="8.5" r="3.5" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 20v-1.5a3.5 3.5 0 0 0-2.5-3.35M15.5 5.2a3.5 3.5 0 0 1 0 6.6" />
                </svg>
                @break
            @case('apps')
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="4" y="4" width="6.5" height="6.5" rx="1.5" />
                    <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5" />
                    <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5" />
                    <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5" />
                </svg>
                @break
            @case('history')
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                    <rect x="9" y="3" width="6" height="4" rx="1" />
                    <path stroke-linecap="round" d="M9 12h6M9 16h4" />
                </svg>
                @break
            @case('help')
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9.5a2.5 2.5 0 0 1 4.65 1.25c0 1.5-2.15 2-2.15 3.25" />
                    <circle cx="12" cy="17.25" r="0.75" fill="currentColor" stroke="none" />
                </svg>
                @break
            @case('approval')
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6.5v5.25c0 4.5 3.15 8.2 7.5 9.25 4.35-1.05 7.5-4.75 7.5-9.25V6.5L12 3Z" />
                </svg>
                @break
            @case('monitor')
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="12.5" rx="2" />
                    <path stroke-linecap="round" d="M8 20h8M12 16.5V20M7.5 11.5l3-3 2.5 2.5 3.5-4" />
                </svg>
                @break
            @default
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7Z" />
                    <path stroke-linecap="round" d="M9 9.5h6M9 14.5h4" />
                </svg>
        @endswitch
    </span>

    <span class="mt-3 text-base font-semibold sm:text-lg {{ $palette['label'] }}">
        {{ $label }}
    </span>

    @if ($subtitle)
        <span class="mt-1 text-xs text-slate-600 dark:text-slate-400">
            {{ $subtitle }}
        </span>
    @endif
</a>
