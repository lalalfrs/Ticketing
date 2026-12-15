@props([
    'label',
    'value',
    'caption' => null,
    'href' => null,
    'action' => 'Buka',
    'status' => null,
    'highlight' => false,
])

@php
    $marker = match ($status) {
        'amber' => 'bg-amber-500',
        'emerald' => 'bg-emerald-500',
        'sky' => 'bg-sky-500',
        default => null,
    };
    $tag = $href ? 'a' : ($attributes->has('x-on:click') ? 'button' : 'div');
    $interactive = $tag !== 'div';

    $baseClass = $highlight
        ? 'group flex min-w-0 flex-col justify-between gap-3 rounded-xl bg-mnc-navy p-4 text-left text-white transition-colors dark:bg-mnc-blue'.($interactive ? ' hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:hover:bg-blue-600 dark:focus-visible:ring-sky-400' : '')
        : 'group flex min-w-0 flex-col justify-between gap-3 rounded-xl border border-ws-light-border bg-white p-4 text-left transition-colors dark:border-ws-border dark:bg-ws-surface'.($interactive ? ' hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:hover:border-sky-400 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400' : '');
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    @if ($tag === 'button') type="button" @endif
    {{ $attributes->merge(['class' => $baseClass]) }}
>
    <div>
        <div class="flex items-center justify-between gap-2">
            <p class="font-mono text-2xl font-semibold leading-none tabular-nums {{ $highlight ? 'text-white' : 'text-slate-900 dark:text-slate-100' }}">
                {{ $value }}
            </p>
            @if ($marker)
                <span aria-hidden="true" class="h-2.5 w-2.5 shrink-0 rounded-full {{ $highlight ? 'bg-amber-400' : $marker }}"></span>
            @endif
        </div>
        <p class="mt-2 text-xs font-semibold {{ $highlight ? 'text-white' : 'text-slate-900 dark:text-slate-100' }}">
            {{ $label }}
        </p>
        @if ($caption)
            <p class="mt-0.5 text-[11px] {{ $highlight ? 'text-sky-200 dark:text-blue-100' : 'text-slate-500 dark:text-slate-400' }}">
                {{ $caption }}
            </p>
        @endif
    </div>

    @if ($interactive)
        <span class="text-xs font-semibold group-hover:underline {{ $highlight ? 'text-amber-300' : 'text-mnc-navy dark:text-sky-300' }}">
            {{ $action }}
        </span>
    @endif
</{{ $tag }}>
