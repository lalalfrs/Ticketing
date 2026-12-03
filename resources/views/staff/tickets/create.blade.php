<x-app-layout title="Membuat Tiket">
    <x-slot name="header">
        <div class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:p-8 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 border-b-2 border-primary pb-5 sm:flex-row sm:items-center sm:justify-between dark:border-sky-400">
                <div class="space-y-1.5">
                    <h1 class="text-xl font-semibold tracking-tight text-primary sm:text-2xl lg:text-[28px] dark:text-white">
                        Membuat Tiket
                    </h1>
                    <p class="text-sm text-ink-secondary md:text-base dark:text-slate-300">
                        Isi form request untuk membuat tiket baru. Setelah dikirim, tiket akan berstatus menunggu approval kepala staff IT.
                    </p>
                </div>

                <a
                    href="{{ route('staff.service-catalog.index') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                >
                    Lihat Service Katalog
                </a>
            </div>
        </div>
    </x-slot>

    @if (session('status'))
        <div
            role="status"
            aria-live="polite"
            class="mb-6 rounded-md border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
        >
            {{ session('status') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8">
        {{-- Form request untuk membuat tiket --}}
        <section
            aria-labelledby="form-tiket-heading"
            class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:col-span-6 dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="form-tiket-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Form Request Tiket
                </h2>
                <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                    Lengkapi rincian kebutuhan atau kendala yang ingin diajukan.
                </p>
            </div>

            <form method="POST" action="{{ route('staff.tickets.store') }}" class="mt-5 space-y-5">
                @csrf

                <div>
                    <label for="service_category" class="block text-sm font-medium text-ink dark:text-slate-200">
                        Layanan dari Service Katalog (Opsional)
                    </label>
                    <select
                        id="service_category"
                        name="service_category"
                        class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    >
                        <option value="">Pilih layanan jika sesuai...</option>
                        @foreach ($services as $service)
                            <option
                                value="{{ $service['name'] }}"
                                @selected(old('service_category', $selectedService) === $service['name'])
                            >
                                {{ $service['name'] }} ({{ $service['category'] }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('service_category')" />
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-ink dark:text-slate-200">
                        Judul Request Tiket
                    </label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ old('title') }}"
                        required
                        placeholder="Contoh: Permintaan perbaikan printer ruang kerja"
                        class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('title')" />
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-ink dark:text-slate-200">
                        Deskripsi Permintaan
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        required
                        placeholder="Jelaskan detail kendala atau layanan yang dibutuhkan..."
                        class="mt-1.5 block w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    >{{ old('description') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <button
                    type="submit"
                    class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300 dark:focus-visible:ring-sky-300 dark:focus-visible:ring-offset-slate-900"
                >
                    Submit Tiket
                </button>
            </form>
        </section>

        {{-- Status tiket yang sudah dikirim oleh staff --}}
        <section
            aria-labelledby="tiket-terkirim-heading"
            class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:col-span-6 dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="tiket-terkirim-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Tiket yang Anda Ajukan
                </h2>
                <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                    Pantau status persetujuan kepala staff IT dan progres pengerjaan tiket Anda.
                </p>
            </div>

            @if ($myTickets->isEmpty())
                <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-medium text-ink dark:text-slate-100">
                        Anda belum mengajukan tiket.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                        Isi form di samping lalu tekan Submit Tiket untuk mengajukan permintaan pertama Anda.
                    </p>
                </div>
            @else
                <div class="mt-5 space-y-3">
                    @foreach ($myTickets as $ticket)
                        <article class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                    {{ $ticket->ticket_code }}
                                </span>

                                @if ($ticket->isPendingApproval())
                                    <span class="rounded-sm border border-sky-600/50 bg-sky-50 px-2 py-0.5 text-xs font-semibold text-sky-900 dark:border-sky-400/60 dark:bg-sky-950/60 dark:text-sky-200">
                                        Menunggu Approval Kepala Staff IT
                                    </span>
                                @elseif ($ticket->isInProgress())
                                    <span class="rounded-sm border border-amber-600/50 bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-900 dark:border-amber-500/60 dark:bg-amber-950/60 dark:text-amber-200">
                                        In Progress
                                    </span>
                                @else
                                    <span class="rounded-sm border border-emerald-600/50 bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                                        Selesai
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-1.5 break-words text-sm font-semibold text-ink dark:text-white">
                                {{ $ticket->title }}
                            </h3>

                            @if ($ticket->service_category)
                                <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">
                                    Layanan: {{ $ticket->service_category }}
                                </p>
                            @endif

                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                                Diajukan {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                            </p>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
