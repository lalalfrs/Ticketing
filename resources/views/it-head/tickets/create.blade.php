<x-app-layout title="Pembuatan Tiket">
    <x-slot name="header">
        <x-page-banner
            title="Pembuatan Tiket"
            subtitle="Isi form request untuk membuat dan mengirim tiket baru dari akun Kepala Staff IT."
            badge="Kepala Staff IT"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Kembali ke Dashboard
                </a>
            </x-slot>
        </x-page-banner>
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
        <section
            aria-labelledby="form-buat-tiket-ithead-heading"
            class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:col-span-6 dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="form-buat-tiket-ithead-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Form Request Tiket
                </h2>
            </div>

            <form method="POST" action="{{ route('it-head.tickets.store') }}" class="mt-5 space-y-5">
                @csrf

                <div>
                    <label for="ithead_service_category" class="block text-sm font-medium text-ink dark:text-slate-200">
                        Kategori Layanan (Opsional)
                    </label>
                    <select
                        id="ithead_service_category"
                        name="service_category"
                        class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white"
                    >
                        <option value="">Pilih kategori layanan...</option>
                        @foreach ($services as $service)
                            <option value="{{ $service['name'] }}" @selected(old('service_category') === $service['name'])>
                                {{ $service['name'] }} ({{ $service['category'] }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('service_category')" />
                </div>

                <div>
                    <label for="ithead_title" class="block text-sm font-medium text-ink dark:text-slate-200">
                        Judul Request Tiket
                    </label>
                    <input
                        id="ithead_title"
                        name="title"
                        type="text"
                        value="{{ old('title') }}"
                        required
                        placeholder="Tuliskan judul permintaan tiket..."
                        class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('title')" />
                </div>

                <div>
                    <label for="ithead_description" class="block text-sm font-medium text-ink dark:text-slate-200">
                        Deskripsi Permintaan
                    </label>
                    <textarea
                        id="ithead_description"
                        name="description"
                        rows="4"
                        required
                        placeholder="Jelaskan detail permintaan tiket..."
                        class="mt-1.5 block w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white"
                    >{{ old('description') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <button
                    type="submit"
                    class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                >
                    Submit Tiket
                </button>
            </form>
        </section>

        <section
            aria-labelledby="daftar-tiket-ithead-dibuat-heading"
            class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:col-span-6 dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="daftar-tiket-ithead-dibuat-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Tiket yang Anda Submit
                </h2>
            </div>

            @if ($myTickets->isEmpty())
                <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-medium text-ink dark:text-slate-100">
                        Belum ada tiket yang disubmit.
                    </p>
                </div>
            @else
                <div class="mt-5 space-y-3">
                    @foreach ($myTickets as $ticket)
                        <article class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                            <span class="text-xs font-semibold text-primary dark:text-sky-300">{{ $ticket->ticket_code }}</span>
                            <h3 class="mt-1 break-words text-sm font-semibold text-ink dark:text-white">{{ $ticket->title }}</h3>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                                Disubmit {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                            </p>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
