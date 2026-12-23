@php
    $hasViteAssets = file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'));
    $code = $warning['code'] ?? 'DB-QUERY';
    $category = $warning['category'] ?? 'Peringatan Layanan Database';
    $title = $warning['title'] ?? 'Terjadi Kendala Pemrosesan Database';
    $summary = $warning['summary'] ?? 'Permintaan Anda belum dapat diselesaikan karena terjadi gangguan sementara pada layanan database.';
    $hint = $warning['hint'] ?? 'Silakan muat ulang halaman beberapa saat lagi.';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ $title }} · {{ config('app.name', 'ERP Internal') }}</title>

        <link rel="icon" type="image/png" href="{{ asset('images/mnc-logo.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=lexend:400,500,600,700&display=swap" rel="stylesheet" />

        <script>
            (function () {
                try {
                    var saved = localStorage.getItem('erp_theme');
                    var isDark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
                    document.documentElement.classList.toggle('dark', isDark);
                } catch (e) {}
            })();
        </script>

        @if ($hasViteAssets)
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                body { margin: 0; font-family: 'Lexend', system-ui, sans-serif; background: #F4F7FC; color: #0F172A; }
                .dark body { background: #080D1A; color: #F1F5F9; }
            </style>
        @endif
    </head>
    <body
        class="font-sans text-slate-900 antialiased bg-ws-light-canvas dark:bg-ws-canvas dark:text-slate-100"
        x-data="{
            dark: document.documentElement.classList.contains('dark'),
            flying: false,
            toggleTheme() {
                this.flying = true;
                this.dark = !this.dark;
                document.documentElement.classList.toggle('dark', this.dark);
                try { localStorage.setItem('erp_theme', this.dark ? 'dark' : 'light'); } catch (e) {}
                setTimeout(() => { this.flying = false; }, 560);
            }
        }"
    >
        <div class="flex min-h-dvh flex-col">
            <header class="border-b border-ws-light-border bg-white px-4 py-3 sm:px-6 lg:px-8 dark:border-ws-border dark:bg-ws-surface">
                <div class="mx-auto flex w-full max-w-4xl items-center justify-between gap-4">
                    <a
                        href="{{ $homeUrl }}"
                        class="btn-interactive inline-flex min-h-[44px] min-w-0 items-center gap-2.5 rounded-xl px-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                    >
                        <img
                            src="{{ asset('images/mnc-logo.png') }}"
                            alt="Logo MNC University"
                            width="557"
                            height="448"
                            fetchpriority="high"
                            class="h-8 w-auto shrink-0 dark:brightness-0 dark:invert"
                        >
                        <span class="truncate text-sm font-semibold tracking-tight text-mnc-navy sm:text-base dark:text-slate-100">
                            Portal ERP Internal MNC University
                        </span>
                    </a>

                    <x-theme-toggle />
                </div>
            </header>

            <main class="mx-auto flex w-full max-w-2xl flex-1 items-center px-4 py-8 sm:px-6">
                <section
                    role="alert"
                    aria-labelledby="db-warning-heading"
                    data-database-warning="{{ $code }}"
                    class="w-full rounded-2xl border-2 border-amber-700/70 bg-white p-6 shadow-sm sm:p-8 dark:border-amber-400/70 dark:bg-ws-surface"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-2 rounded-full border border-amber-700/50 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-950 dark:border-amber-400/60 dark:bg-amber-950/70 dark:text-amber-100">
                            <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-amber-700 dark:text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                            </svg>
                            <span>Peringatan · {{ $category }}</span>
                        </span>

                        <span class="font-mono text-xs font-medium tabular-nums text-slate-600 dark:text-slate-300">
                            Ref: {{ $code }}
                        </span>
                    </div>

                    <h1 id="db-warning-heading" class="mt-4 text-xl font-semibold tracking-tight text-mnc-navy sm:text-2xl dark:text-slate-100">
                        {{ $title }}
                    </h1>

                    <p class="mt-2.5 text-sm leading-relaxed text-slate-700 sm:text-base dark:text-slate-200">
                        {{ $summary }}
                    </p>

                    <div class="mt-5 rounded-xl border border-amber-700/40 bg-amber-50/90 p-4 dark:border-amber-400/40 dark:bg-amber-950/40">
                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-950 dark:text-amber-200">
                            Saran Tindak Lanjut
                        </p>
                        <p class="mt-1.5 text-sm leading-relaxed text-amber-950 dark:text-amber-100">
                            {{ $hint }}
                        </p>
                    </div>

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                        <a
                            href="{{ $retryUrl }}"
                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-600 focus-visible:ring-offset-2 dark:focus-visible:ring-amber-400 dark:focus-visible:ring-offset-ws-surface"
                        >
                            <svg aria-hidden="true" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M5.64 18.36A9 9 0 0 0 19.5 15M18.36 5.64A9 9 0 0 0 4.5 9" />
                            </svg>
                            <span>{{ $isSafeMethod ? 'Muat Ulang Halaman' : 'Kembali & Coba Lagi' }}</span>
                        </a>

                        @if ($backUrl && $backUrl !== $retryUrl)
                            <a
                                href="{{ $backUrl }}"
                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2.5 text-sm font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                            >
                                Kembali ke Halaman Sebelumnya
                            </a>
                        @endif

                        @if ($retryUrl !== $homeUrl)
                            <a
                                href="{{ $homeUrl }}"
                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2.5 text-sm font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                            >
                                Ke Halaman Utama
                            </a>
                        @endif
                    </div>

                    <p class="mt-5 border-t border-ws-light-border pt-3.5 font-mono text-xs tabular-nums text-slate-500 dark:border-ws-border dark:text-slate-400">
                        Waktu tercatat: {{ $occurredAt }} · Detail teknis disimpan secara internal pada log server.
                    </p>
                </section>
            </main>

            <footer class="border-t border-ws-light-border bg-white px-6 py-4 text-center text-xs text-slate-500 dark:border-ws-border dark:bg-ws-surface dark:text-slate-400">
                {{ date('Y') }} &copy; Hak Cipta MNC University.
            </footer>
        </div>
    </body>
</html>
