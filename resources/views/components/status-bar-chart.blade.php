@props([
    'title' => 'Distribusi Status Ticket',
    'bars' => [],
])

@php
    $counts = array_map(static fn (array $bar): int => (int) ($bar['count'] ?? 0), $bars);
    $maxCount = max(1, ...(empty($counts) ? [1] : $counts));
    $midCount = (int) ceil($maxCount / 2);
    $totalCount = array_sum($counts);
    $hasLinks = count(array_filter($bars, static fn (array $bar): bool => ! empty($bar['href']))) > 0;

    $summaryParts = array_map(
        static fn (array $bar): string => ($bar['label'] ?? '').': '.((int) ($bar['count'] ?? 0)),
        $bars
    );
    $ariaSummary = $title.'. Total '.$totalCount.' ticket ('.implode(', ', $summaryParts).').';
@endphp

<div
    role="{{ $hasLinks ? 'region' : 'img' }}"
    aria-label="{{ $ariaSummary }}"
    class="mt-5 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 dark:border-ws-border dark:bg-ws-canvas/60"
>
    <div class="mb-3 flex items-center justify-between gap-2">
        <p class="text-xs font-medium uppercase tracking-wider text-slate-600 dark:text-slate-400">
            {{ $title }}
        </p>
        <span class="font-mono text-xs font-medium tabular-nums text-mnc-navy dark:text-sky-300">
            Total: {{ $totalCount }}
        </span>
    </div>

    <div class="flex items-end gap-3">
        {{-- Y-Axis Scale --}}
        <div aria-hidden="true" class="flex h-36 shrink-0 flex-col justify-between pb-6 pt-5 pr-1 text-right font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
            <span>{{ $maxCount }}</span>
            <span>{{ $midCount }}</span>
            <span>0</span>
        </div>

        {{-- Bars Grid with Crisp Horizontal Guide Lines --}}
        <div class="relative flex-1">
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-5 bottom-6 flex flex-col justify-between">
                <div class="border-t border-dashed border-ws-light-border dark:border-ws-border"></div>
                <div class="border-t border-dashed border-ws-light-border dark:border-ws-border"></div>
                <div class="border-t border-ws-light-border dark:border-ws-border"></div>
            </div>

            <div class="relative grid h-36 gap-3" style="grid-template-columns: repeat({{ max(1, count($bars)) }}, minmax(0, 1fr));">
                @foreach ($bars as $bar)
                    @php
                        $count = (int) ($bar['count'] ?? 0);
                        $label = (string) ($bar['label'] ?? '');
                        $href = $bar['href'] ?? null;
                        $heightPct = $count > 0 ? max(16, (int) round(($count / $maxCount) * 100)) : 6;
                        $isHighlighted = (bool) ($bar['highlight'] ?? false);
                        $barColor = $count === 0
                            ? 'bg-slate-200 dark:bg-slate-800'
                            : ($isHighlighted
                                ? 'bg-mnc-navy group-hover:bg-mnc-blue dark:bg-sky-400 dark:group-hover:bg-sky-300'
                                : 'bg-amber-600 group-hover:bg-amber-500 dark:bg-amber-400 dark:group-hover:bg-amber-300');
                    @endphp
                    @if ($href)
                        <a
                            href="{{ $href }}"
                            aria-label="Lihat {{ $count }} ticket berstatus {{ $label }}"
                            title="Buka daftar ticket {{ $label }} ({{ $count }})"
                            class="group flex h-full flex-col items-center justify-end rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                        >
                            <span class="mb-1 shrink-0 font-mono text-[11px] font-semibold leading-none tabular-nums {{ $count > 0 ? 'text-slate-900 group-hover:text-mnc-blue dark:text-slate-100 dark:group-hover:text-sky-300' : 'text-slate-400 dark:text-slate-500' }}">
                                {{ $count }}
                            </span>
                            <div class="flex h-[92px] w-full items-end justify-center">
                                <div
                                    class="w-full max-w-[44px] rounded-t-lg transition-[height,background-color] duration-200 {{ $barColor }}"
                                    style="height: {{ $heightPct }}%;"
                                ></div>
                            </div>
                            <span class="mt-2 block w-full shrink-0 truncate text-center text-[11px] font-medium leading-none text-slate-600 group-hover:text-mnc-navy group-hover:underline dark:text-slate-300 dark:group-hover:text-sky-300">
                                {{ $label }}
                            </span>
                        </a>
                    @else
                        <div class="flex h-full flex-col items-center justify-end">
                            <span class="mb-1 shrink-0 font-mono text-[11px] font-semibold leading-none tabular-nums {{ $count > 0 ? 'text-slate-900 dark:text-slate-100' : 'text-slate-400 dark:text-slate-500' }}">
                                {{ $count }}
                            </span>
                            <div class="flex h-[92px] w-full items-end justify-center">
                                <div
                                    class="w-full max-w-[44px] rounded-t-lg transition-[height] duration-200 {{ $barColor }}"
                                    style="height: {{ $heightPct }}%;"
                                ></div>
                            </div>
                            <span class="mt-2 block w-full shrink-0 truncate text-center text-[11px] font-medium leading-none text-slate-600 dark:text-slate-300">
                                {{ $label }}
                            </span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    @if ($hasLinks)
        <p class="mt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
            Klik batang status untuk langsung membuka daftar ticket terkait.
        </p>
    @endif
</div>
