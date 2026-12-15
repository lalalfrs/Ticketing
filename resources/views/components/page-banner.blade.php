@props([
    'title',
    'subtitle' => null,
    'badge' => null,
    'meta' => null,
])

<div class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-lg font-semibold tracking-tight text-mnc-navy sm:text-xl dark:text-slate-100">
                    {{ $title }}
                </h1>
                @if ($badge)
                    <span class="inline-flex items-center rounded-ws-md border border-ws-light-border bg-ws-light-canvas px-2.5 py-0.5 text-xs font-medium text-mnc-navy dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300">
                        {{ $badge }}
                    </span>
                @endif
                @if ($meta)
                    <span class="inline-flex items-center rounded-ws-md border border-ws-light-border bg-ws-light-hover px-2.5 py-0.5 font-mono text-xs text-mnc-navy dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300">
                        {{ $meta }}
                    </span>
                @endif
            </div>

            @if ($subtitle)
                <p class="mt-1.5 max-w-3xl text-xs leading-relaxed text-slate-600 sm:text-sm dark:text-slate-400">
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

    @isset($footer)
        <div class="mt-4 border-t border-ws-light-border pt-3 text-xs text-slate-600 dark:border-ws-border dark:text-slate-400">
            {{ $footer }}
        </div>
    @endisset
</div>
