@props([
    'title',
    'subtitle' => null,
    'badge' => null,
    'meta' => null,
])

@if (Auth::user()?->isStaff())
    <div class="flex flex-col gap-3 border-b border-ws-light-border pb-4 sm:flex-row sm:items-center sm:justify-between dark:border-ws-border">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-lg font-semibold tracking-tight text-mnc-navy dark:text-slate-100">
                    {{ $title }}
                </h1>
                @if ($badge)
                    <span class="inline-flex items-center rounded-ws-md border border-ws-light-border bg-white px-2 py-0.5 text-xs font-medium text-mnc-navy dark:border-ws-border dark:bg-ws-surface dark:text-sky-300">
                        {{ $badge }}
                    </span>
                @endif
                @if ($meta)
                    <span class="inline-flex items-center rounded-ws-md border border-ws-light-border bg-ws-light-hover px-2 py-0.5 font-mono text-xs text-mnc-navy dark:border-ws-border dark:bg-ws-surface dark:text-sky-300">
                        {{ $meta }}
                    </span>
                @endif
            </div>

            @if ($subtitle)
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        @isset($actions)
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                {{ $actions }}
            </div>
        @endisset
    </div>
@else
<div class="institutional-banner relative overflow-hidden rounded-md border border-[#1E3A8A] border-b-4 border-b-amber-400 p-5 text-white md:p-7 dark:border-slate-700 dark:border-b-amber-400">
    {{-- Subtle heraldic MNC Eagle watermark on the right side --}}
    <svg
        aria-hidden="true"
        viewBox="0 0 64 52"
        fill="currentColor"
        class="pointer-events-none absolute -right-4 -top-4 h-44 w-44 text-amber-300 opacity-[0.09] md:right-4 md:h-52 md:w-52"
    >
        <path d="M2 6C11 11 19 16 25 20L25 32C18 30 11 26 5 20C8 20 11 20 14 19C9 16 4 12 2 6Z" />
        <path d="M62 6C53 11 45 16 39 20L39 32C46 30 53 26 59 20C56 20 53 20 50 19C55 16 60 12 62 6Z" />
        <path d="M27 16L30 7L26 7L34 4L39 4L35 8L37 16Z" />
        <path d="M25 18H39V31C39 35 35.5 38.5 32 40C28.5 38.5 25 35 25 31V18ZM28 22V31H31.2V22H28ZM32.8 22V31H36V22H32.8Z" />
        <path d="M29 40L25 47L31 51V45.5C30.1 45.2 29.5 44.4 29.5 43.5C29.5 42.4 30.6 41.5 32 41.5C33.4 41.5 34.5 42.4 34.5 43.5C34.5 44.4 33.9 45.2 33 45.5V51L39 47L35 40H29Z" />
    </svg>

    <div class="relative z-10 flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-3xl space-y-2">
            <h1 class="text-xl font-semibold tracking-tight text-white sm:text-2xl lg:text-[30px] lg:leading-tight">
                {{ $title }}
            </h1>

            @if ($subtitle)
                <p class="text-sm leading-relaxed text-slate-200 md:text-base">
                    {{ $subtitle }}
                </p>
            @endif

            @if ($badge || $meta)
                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    @if ($badge)
                        <span class="inline-flex items-center rounded-sm bg-amber-400 px-3 py-1 text-xs font-semibold text-slate-950 md:text-sm">
                            {{ $badge }}
                        </span>
                    @endif
                    @if ($meta)
                        <span class="inline-flex items-center rounded-sm border border-white/30 bg-white/10 px-3 py-1 text-xs font-medium text-white md:text-sm">
                            {{ $meta }}
                        </span>
                    @endif
                </div>
            @endif
        </div>

        @isset($actions)
            <div class="flex shrink-0 flex-wrap items-center gap-3">
                {{ $actions }}
            </div>
        @endisset
    </div>

    @isset($footer)
        <div class="relative z-10 mt-5 border-t border-white/20 pt-3.5 text-xs text-slate-200 md:text-sm">
            {{ $footer }}
        </div>
    @endisset
</div>
@endif
