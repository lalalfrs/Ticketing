@props([
    'label',
    'value',
    'caption' => null,
    'href' => null,
    'action' => 'Buka',
    // Status marker only for values that map to a real ticket status: amber = in progress, emerald = done, sky = waiting.
    'status' => null,
])

@php
    $marker = match ($status) {
        'amber' => 'bg-amber-500',
        'emerald' => 'bg-emerald-600',
        'sky' => 'bg-sky-600',
        default => null,
    };
    $tag = $href ? 'a' : ($attributes->has('x-on:click') ? 'button' : 'div');
    $interactive = $tag !== 'div';
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    @if ($tag === 'button') type="button" @endif
    {{ $attributes->merge(['class' => 'group flex min-w-0 flex-col justify-between gap-4 bg-white p-5 text-left dark:bg-slate-900'.($interactive ? ' transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary dark:hover:bg-slate-800/70 dark:focus-visible:ring-sky-400' : '')]) }}
>
    <div>
        <p class="flex items-center gap-2 text-sm font-medium text-ink-secondary dark:text-slate-300">
            @if ($marker)
                <span aria-hidden="true" class="h-2 w-2 shrink-0 rounded-[2px] {{ $marker }}"></span>
            @endif
            {{ $label }}
        </p>
        <p class="mt-2 text-3xl font-semibold leading-none tabular-nums text-ink lg:text-[34px] dark:text-white">{{ $value }}</p>
        @if ($caption)
            <p class="mt-2 text-xs text-ink-muted dark:text-slate-400">{{ $caption }}</p>
        @endif
    </div>

    @if ($interactive)
        <span class="text-sm font-semibold text-primary group-hover:underline dark:text-sky-300">{{ $action }}</span>
    @endif
</{{ $tag }}>
