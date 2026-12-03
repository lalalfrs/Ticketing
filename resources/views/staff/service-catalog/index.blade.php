<x-app-layout title="Service Katalog">
    <x-slot name="header">
        <div class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:p-8 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 border-b-2 border-primary pb-5 sm:flex-row sm:items-center sm:justify-between dark:border-sky-400">
                <div class="space-y-1.5">
                    <h1 class="text-xl font-semibold tracking-tight text-primary sm:text-2xl lg:text-[28px] dark:text-white">
                        Service Katalog
                    </h1>
                    <p class="text-sm text-ink-secondary md:text-base dark:text-slate-300">
                        Lihat dan pilih layanan yang tersedia untuk langsung mengisi form pembuatan tiket.
                    </p>
                </div>

                <a
                    href="{{ route('staff.tickets.create') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                >
                    Buat Tiket Langsung
                </a>
            </div>
        </div>
    </x-slot>

    <section aria-labelledby="daftar-layanan-heading" class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <h2 id="daftar-layanan-heading" class="sr-only">Daftar Layanan Tersedia</h2>

        @foreach ($services as $service)
            <article class="flex flex-col justify-between rounded-lg border border-line bg-white p-5 shadow-sm md:p-6 dark:border-slate-800 dark:bg-slate-900">
                <div>
                    <span class="inline-flex rounded-sm border border-primary/30 bg-primary-soft px-2.5 py-0.5 text-xs font-semibold text-primary dark:border-sky-400/40 dark:bg-slate-800 dark:text-sky-300">
                        {{ $service['category'] }}
                    </span>

                    <h3 class="mt-3 text-lg font-semibold text-ink dark:text-white">
                        {{ $service['name'] }}
                    </h3>

                    <p class="mt-1.5 text-sm leading-relaxed text-ink-secondary dark:text-slate-300">
                        {{ $service['description'] }}
                    </p>
                </div>

                <div class="mt-5 border-t border-line pt-4 dark:border-slate-800">
                    <a
                        href="{{ route('staff.tickets.create', ['layanan' => $service['name']]) }}"
                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                    >
                        Pilih Layanan Ini
                    </a>
                </div>
            </article>
        @endforeach
    </section>
</x-app-layout>
