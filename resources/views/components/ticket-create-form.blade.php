@props([
    'action',
    'categories',
    'applications',
    'selectedCategory' => '',
    'idPrefix' => 'ticket',
    'titlePlaceholder' => 'Contoh: Kendala akses modul akademik SIA',
    'descriptionPlaceholder' => 'Jelaskan detail kendala, fitur, atau kebutuhan aplikasi yang diajukan...',
])

@php
    $resolvedCategory = old('service_category', $selectedCategory);
    $resolvedApplicationId = old('application_id');
    $applicationsPayload = $applications
        ->values()
        ->map(fn ($app, int $idx): array => [
            'id' => (int) $app->id,
            'number' => $idx + 1,
            'name' => (string) $app->name,
            'description' => (string) ($app->description ?? ''),
        ])
        ->all();
    $canManageApplications = Auth::user()?->isAdmin() || Auth::user()?->isHeadOfIt();
    $categoryDescriptions = [
        \App\Models\Ticket::CATEGORY_BANTUAN_ERP => 'Kendala operasional, error, atau permintaan bantuan pada sistem yang berjalan.',
        \App\Models\Ticket::CATEGORY_PENAMBAHAN_FITUR => 'Usulan fitur baru, pengembangan modul, atau penyesuaian alur pada aplikasi yang sudah ada.',
        \App\Models\Ticket::CATEGORY_PENAMBAHAN_APLIKASI => 'Pengajuan pembangunan atau pengadaan aplikasi maupun sistem baru.',
    ];
@endphp

<form method="POST" action="{{ $action }}" class="mt-5 space-y-6">
    @csrf

    {{-- 1. Kategori Ticket (3 pilihan tetap) --}}
    <fieldset x-data="{ selectedCategory: @js($resolvedCategory) }">
        <legend class="block text-sm font-semibold text-ink dark:text-slate-100">
            Kategori Ticket <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
        </legend>
        <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
            Pilih satu kategori yang paling sesuai dengan jenis permintaan Anda.
        </p>

        <div class="mt-3 space-y-2.5">
            @foreach ($categories as $index => $category)
                @php
                    $radioId = $idPrefix.'_category_'.$index;
                    $isChecked = $resolvedCategory === $category;
                @endphp
                <label
                    for="{{ $radioId }}"
                    x-bind:class="selectedCategory === @js($category)
                        ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800'
                        : 'border border-slate-400 bg-white hover:border-primary hover:bg-subtle dark:border-slate-600 dark:bg-slate-950 dark:hover:border-sky-400 dark:hover:bg-slate-800/70'"
                    class="btn-interactive flex min-h-[44px] cursor-pointer items-start gap-3 rounded-md p-3.5 focus-within:ring-2 focus-within:ring-primary dark:focus-within:ring-sky-400 {{ $isChecked ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800' : 'border border-slate-400 bg-white hover:border-primary hover:bg-subtle dark:border-slate-600 dark:bg-slate-950 dark:hover:border-sky-400 dark:hover:bg-slate-800/70' }}"
                >
                    <input
                        id="{{ $radioId }}"
                        name="service_category"
                        type="radio"
                        value="{{ $category }}"
                        x-model="selectedCategory"
                        @checked($isChecked)
                        required
                        class="mt-0.5 h-4 w-4 shrink-0 border-slate-500 text-primary focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-sky-400 dark:focus:ring-sky-400"
                    />
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-semibold text-ink dark:text-white">
                            {{ $category }}
                        </span>
                        @if (isset($categoryDescriptions[$category]))
                            <span class="mt-0.5 block text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                                {{ $categoryDescriptions[$category] }}
                            </span>
                        @endif
                    </span>
                </label>
            @endforeach
        </div>
        <x-input-error class="mt-2" :messages="$errors->get('service_category')" />
    </fieldset>

    {{-- 2. Judul Permintaan Ticket --}}
    <div>
        <label for="{{ $idPrefix }}_title" class="block text-sm font-semibold text-ink dark:text-slate-100">
            Judul Permintaan Ticket <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
        </label>
        <input
            id="{{ $idPrefix }}_title"
            name="title"
            type="text"
            value="{{ old('title') }}"
            required
            placeholder="{{ $titlePlaceholder }}"
            class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-slate-500 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
        />
        <x-input-error class="mt-2" :messages="$errors->get('title')" />
    </div>

    {{-- 3. Pilihan Aplikasi via Modal + Search Bar --}}
    <div
        x-data="{
            open: false,
            loading: false,
            errorMessage: '',
            query: '',
            endpoint: @js(route('applications.list')),
            applications: @js($applicationsPayload),
            selectedId: @js($resolvedApplicationId !== null && $resolvedApplicationId !== '' ? (int) $resolvedApplicationId : null),
            get selectedApp() {
                return this.applications.find((item) => Number(item.id) === Number(this.selectedId)) || null;
            },
            get filteredApplications() {
                const keyword = this.query.trim().toLowerCase();
                if (!keyword) {
                    return this.applications;
                }
                return this.applications.filter((item) => {
                    const haystack = (item.name + ' ' + (item.description || '')).toLowerCase();
                    return haystack.includes(keyword);
                });
            },
            openModal() {
                this.open = true;
                this.errorMessage = '';
                document.body.classList.add('overflow-y-hidden');
                this.$nextTick(() => {
                    if (this.$refs.searchInput) {
                        this.$refs.searchInput.focus();
                    }
                });
                this.refreshApplications(false);
            },
            closeModal() {
                this.open = false;
                document.body.classList.remove('overflow-y-hidden');
                this.$nextTick(() => {
                    if (this.$refs.triggerButton) {
                        this.$refs.triggerButton.focus();
                    }
                });
            },
            selectApplication(app) {
                this.selectedId = Number(app.id);
                this.closeModal();
            },
            trapFocus(event) {
                const dialog = this.$refs.modalPanel;
                if (!dialog) {
                    return;
                }
                const focusables = [...dialog.querySelectorAll('a[href], button:not([disabled]), input:not([type=hidden]):not([disabled]), [tabindex]:not([tabindex=-1])')]
                    .filter((el) => el.offsetParent !== null);
                if (focusables.length === 0) {
                    return;
                }
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            },
            async refreshApplications(showSpinner = true) {
                if (showSpinner || this.applications.length === 0) {
                    this.loading = true;
                }
                this.errorMessage = '';
                try {
                    const response = await fetch(this.endpoint, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                    });
                    if (!response.ok) {
                        throw new Error('HTTP ' + response.status);
                    }
                    const payload = await response.json();
                    if (Array.isArray(payload.applications)) {
                        this.applications = payload.applications.map((item, idx) => ({
                            id: Number(item.id),
                            number: idx + 1,
                            name: String(item.name || ''),
                            description: String(item.description || ''),
                        }));
                    }
                } catch (err) {
                    this.errorMessage = 'Gagal memuat daftar aplikasi terbaru dari server. Anda tetap dapat memilih dari daftar yang tersedia atau coba muat ulang.';
                } finally {
                    this.loading = false;
                }
            },
        }"
        x-on:keydown.escape.window="if (open) closeModal()"
    >
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label for="{{ $idPrefix }}_application_trigger" class="block text-sm font-semibold text-ink dark:text-slate-100">
                Aplikasi Terkait <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
            </label>

            @if ($canManageApplications)
                <a
                    href="{{ route('applications.index') }}"
                    class="text-xs font-semibold text-primary underline-offset-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:text-sky-300"
                >
                    Kelola Daftar Aplikasi
                </a>
            @endif
        </div>

        <input type="hidden" name="application_id" x-bind:value="selectedId ?? ''" />

        <button
            id="{{ $idPrefix }}_application_trigger"
            x-ref="triggerButton"
            type="button"
            x-on:click="openModal()"
            aria-haspopup="dialog"
            x-bind:aria-expanded="open.toString()"
            aria-controls="{{ $idPrefix }}_application_modal"
            class="btn-interactive mt-1.5 flex min-h-[48px] w-full items-center justify-between gap-3 rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-left text-sm hover:border-primary hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:hover:border-sky-400 dark:hover:bg-slate-900 dark:focus-visible:ring-sky-400"
        >
            <span class="min-w-0 flex-1">
                <template x-if="selectedApp">
                    <span class="block">
                        <span class="block font-semibold text-ink dark:text-white" x-text="selectedApp.name"></span>
                        <span
                            x-show="selectedApp.description"
                            class="mt-0.5 block truncate text-xs text-slate-600 dark:text-slate-300"
                            x-text="selectedApp.description"
                        ></span>
                    </span>
                </template>
                <template x-if="!selectedApp">
                    <span class="block text-slate-600 dark:text-slate-300">
                        Pilih aplikasi melalui pencarian...
                    </span>
                </template>
            </span>

            <span class="inline-flex shrink-0 items-center gap-1.5 rounded-sm border border-primary/30 bg-primary-soft px-2.5 py-1 text-xs font-semibold text-primary dark:border-sky-400/40 dark:bg-slate-800 dark:text-sky-300">
                <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7" />
                    <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                </svg>
                <span x-text="selectedApp ? 'Ubah' : 'Pilih'">Pilih</span>
            </span>
        </button>

        <x-input-error class="mt-2" :messages="$errors->get('application_id')" />

        {{-- Modal Pilihan Aplikasi dengan Search Bar --}}
        <template x-teleport="body">
            <div
                id="{{ $idPrefix }}_application_modal"
                x-show="open"
                x-cloak
                role="dialog"
                aria-modal="true"
                aria-labelledby="{{ $idPrefix }}_application_modal_title"
                class="fixed inset-0 z-50 flex items-end justify-center p-0 sm:items-center sm:p-4"
            >
                <div
                    x-on:click="closeModal()"
                    aria-hidden="true"
                    class="fixed inset-0 bg-slate-950/60"
                ></div>

                <div
                    x-ref="modalPanel"
                    x-on:keydown.tab="trapFocus($event)"
                    class="relative z-10 flex max-h-[88dvh] w-full flex-col overflow-hidden rounded-t-lg border border-line bg-white shadow-xl sm:max-w-2xl sm:rounded-md dark:border-slate-700 dark:bg-slate-900"
                >
                    {{-- Header Modal --}}
                    <div class="flex items-start justify-between gap-3 border-b border-line px-5 py-4 dark:border-slate-800">
                        <div>
                            <h3
                                id="{{ $idPrefix }}_application_modal_title"
                                class="text-base font-semibold text-ink sm:text-lg dark:text-white"
                            >
                                Pilih Aplikasi Terkait
                            </h3>
                            <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">
                                Cari berdasarkan nama singkat atau keterangan aplikasi, lalu klik untuk memilih.
                            </p>
                        </div>

                        <button
                            type="button"
                            x-on:click="closeModal()"
                            aria-label="Tutup modal pilihan aplikasi"
                            class="btn-interactive inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md border border-slate-300 bg-white text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700 dark:focus-visible:ring-sky-400"
                        >
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Search Bar --}}
                    <div class="border-b border-line bg-subtle px-5 py-3.5 dark:border-slate-800 dark:bg-slate-950/60">
                        <label for="{{ $idPrefix }}_application_search" class="sr-only">
                            Cari nama aplikasi
                        </label>
                        <div class="flex items-center gap-2">
                            <div class="relative flex-1">
                                <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-600 dark:text-slate-300">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="11" cy="11" r="7" />
                                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                                    </svg>
                                </span>
                                <input
                                    id="{{ $idPrefix }}_application_search"
                                    x-ref="searchInput"
                                    type="search"
                                    x-model="query"
                                    autocomplete="off"
                                    placeholder="Cari Sistem Informasi Akademik, HRIS, MNCU Press..."
                                    class="block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white pl-9 pr-3 text-sm text-ink placeholder:text-slate-500 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-white dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                                />
                            </div>

                            <button
                                type="button"
                                x-show="query.trim() !== ''"
                                x-on:click="query = ''; $refs.searchInput.focus()"
                                class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-sm border border-slate-500 bg-white px-3 text-xs font-semibold text-ink hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-500 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                            >
                                Bersihkan
                            </button>
                        </div>
                    </div>

                    {{-- Daftar Hasil & State (Loading / Error / Empty / List) --}}
                    <div class="flex-1 space-y-2 overflow-y-auto px-5 py-4">
                        <div
                            x-show="errorMessage !== ''"
                            role="alert"
                            class="rounded-md border border-rose-600 bg-rose-50 p-3 text-xs text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
                        >
                            <p x-text="errorMessage"></p>
                            <button
                                type="button"
                                x-on:click="refreshApplications(true)"
                                class="btn-interactive mt-2 inline-flex min-h-[36px] items-center rounded-sm border border-rose-700 bg-white px-3 py-1 text-xs font-semibold text-rose-900 hover:bg-rose-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:border-rose-400 dark:bg-slate-900 dark:text-rose-200 dark:hover:bg-slate-800"
                            >
                                Coba Lagi
                            </button>
                        </div>

                        <div
                            x-show="loading"
                            role="status"
                            aria-live="polite"
                            class="rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60"
                        >
                            <p class="text-sm font-medium text-ink dark:text-slate-100">
                                Memuat daftar aplikasi...
                            </p>
                        </div>

                        <div
                            x-show="!loading && applications.length === 0"
                            class="rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60"
                        >
                            <p class="text-sm font-semibold text-ink dark:text-white">
                                Belum ada aplikasi yang terdaftar.
                            </p>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                                Hubungi Administrator atau Kepala Staff IT untuk menambahkan daftar aplikasi.
                            </p>
                            @if ($canManageApplications)
                                <a
                                    href="{{ route('applications.index') }}"
                                    class="btn-interactive mt-3 inline-flex min-h-[44px] items-center justify-center rounded-md bg-primary px-4 py-2 text-xs font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                                >
                                    Buka Manajemen Aplikasi
                                </a>
                            @endif
                        </div>

                        <div
                            x-show="!loading && applications.length > 0 && filteredApplications.length === 0"
                            class="rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60"
                        >
                            <p class="text-sm font-semibold text-ink dark:text-white">
                                Aplikasi tidak ditemukan.
                            </p>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                                Tidak ada aplikasi yang cocok dengan kata kunci "<span class="font-semibold" x-text="query"></span>".
                            </p>
                            <button
                                type="button"
                                x-on:click="query = ''; $refs.searchInput.focus()"
                                class="btn-interactive mt-3 inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-xs font-semibold text-ink hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800"
                            >
                                Reset Pencarian
                            </button>
                        </div>

                        <ul
                            x-show="!loading && filteredApplications.length > 0"
                            role="listbox"
                            aria-label="Daftar aplikasi"
                            class="grid grid-cols-1 gap-2.5 sm:grid-cols-2"
                        >
                            <template x-for="(app, idx) in filteredApplications" :key="app.id">
                                <li>
                                    <button
                                        type="button"
                                        role="option"
                                        x-bind:aria-selected="(Number(selectedId) === Number(app.id)).toString()"
                                        x-on:click="selectApplication(app)"
                                        x-bind:class="Number(selectedId) === Number(app.id)
                                            ? 'border-2 border-primary bg-primary-soft dark:border-sky-400 dark:bg-slate-800'
                                            : 'border border-slate-200 bg-subtle hover:border-primary hover:bg-primary-soft/50 dark:border-slate-700 dark:bg-slate-950 dark:hover:border-sky-400 dark:hover:bg-slate-800/70'"
                                        class="btn-interactive flex h-full min-h-[64px] w-full items-center gap-3 rounded-md px-3.5 py-3 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:focus-visible:ring-sky-400"
                                    >
                                        <span
                                            aria-hidden="true"
                                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary font-mono text-xs font-semibold tabular-nums text-white dark:bg-[#1D4ED8]/35 dark:text-sky-200"
                                            x-text="app.number ?? (idx + 1)"
                                        ></span>

                                        <span class="min-w-0 flex-1">
                                            <span class="block text-sm font-semibold leading-snug text-ink dark:text-white" x-text="app.name"></span>
                                            <span
                                                x-show="app.description"
                                                class="mt-0.5 block line-clamp-1 text-xs text-slate-600 dark:text-slate-300"
                                                x-text="app.description"
                                            ></span>
                                        </span>

                                        <span
                                            x-show="Number(selectedId) === Number(app.id)"
                                            class="inline-flex shrink-0 items-center gap-1 rounded-sm bg-primary px-2 py-1 text-[11px] font-semibold text-white dark:bg-sky-400 dark:text-slate-950"
                                        >
                                            <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.5 7.5a1 1 0 01-1.414 0l-3.5-3.5a1 1 0 011.414-1.42L8.5 12.086l6.79-6.796a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="sr-only sm:not-sr-only">Terpilih</span>
                                        </span>
                                    </button>
                                </li>
                            </template>
                        </ul>
                    </div>

                    {{-- Footer Modal --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line bg-subtle px-5 py-3 dark:border-slate-800 dark:bg-slate-950/60">
                        <p class="text-xs text-slate-600 dark:text-slate-300">
                            Menampilkan <span class="font-semibold text-ink dark:text-white" x-text="filteredApplications.length"></span> dari <span class="font-semibold text-ink dark:text-white" x-text="applications.length"></span> aplikasi
                        </p>

                        <button
                            type="button"
                            x-on:click="closeModal()"
                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- 4. Deskripsi Permintaan --}}
    <div>
        <label for="{{ $idPrefix }}_description" class="block text-sm font-semibold text-ink dark:text-slate-100">
            Deskripsi Permintaan <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
        </label>
        <textarea
            id="{{ $idPrefix }}_description"
            name="description"
            rows="4"
            required
            placeholder="{{ $descriptionPlaceholder }}"
            class="mt-1.5 block w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-slate-500 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
        >{{ old('description') }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('description')" />
    </div>

    <button
        type="submit"
        class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300 dark:focus-visible:ring-sky-300 dark:focus-visible:ring-offset-slate-900"
    >
        Kirim Ticket
    </button>
</form>
