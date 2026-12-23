@props([
    'action',
    'categories',
    'applications',
    'selectedCategory' => '',
    'idPrefix' => 'ticket',
    'titlePlaceholder' => 'Contoh: Penambahan fitur ekspor laporan pada SIA',
    'descriptionPlaceholder' => 'Jelaskan detail penambahan fitur atau pengajuan sistem/website baru...',
])

@php
    $resolvedCategory = old('service_category', $selectedCategory);
    $resolvedApplicationId = old('application_id');
    $resolvedSelectedAppValue = $resolvedApplicationId !== null && $resolvedApplicationId !== ''
        ? ($resolvedApplicationId === \App\Models\Ticket::NEW_SYSTEM_APPLICATION_VALUE
            ? \App\Models\Ticket::NEW_SYSTEM_APPLICATION_VALUE
            : (int) $resolvedApplicationId)
        : null;
    $applicationsPayload = $applications
        ->values()
        ->map(fn ($app, int $idx): array => [
            'id' => (int) $app->id,
            'number' => $idx + 1,
            'isNewSystem' => false,
            'name' => (string) $app->name,
            'description' => (string) ($app->description ?? ''),
        ])
        ->all();
    $canManageApplications = Auth::user()?->isAdmin() || Auth::user()?->isHeadOfIt();
    $categoryDescriptions = [
        \App\Models\Ticket::CATEGORY_PENAMBAHAN_FITUR => 'Usulan fitur baru, pengembangan modul, atau penyesuaian alur pada aplikasi yang sudah ada.',
        \App\Models\Ticket::CATEGORY_PENAMBAHAN_APLIKASI => 'Pengajuan pembangunan atau pengadaan aplikasi, sistem, maupun website baru.',
    ];
@endphp

<form
    method="POST"
    action="{{ $action }}"
    class="mt-5 space-y-5"
    x-data="{
        selectedCategory: @js($resolvedCategory),
        newSystemCategory: @js(\App\Models\Ticket::CATEGORY_PENAMBAHAN_APLIKASI),
        newSystemValue: @js(\App\Models\Ticket::NEW_SYSTEM_APPLICATION_VALUE),
    }"
>
    @csrf

    {{-- 1. Kategori Ticket (2 pilihan) --}}
    <fieldset>
        <legend class="block text-xs font-semibold uppercase tracking-wider text-mnc-navy dark:text-sky-300">
            1. Kategori Ticket <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
        </legend>
        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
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
                        ? 'border-mnc-navy bg-ws-light-hover ring-1 ring-mnc-navy dark:border-sky-400 dark:bg-[#172554]/50 dark:ring-sky-400'
                        : 'border-ws-light-border bg-ws-light-canvas/60 hover:border-mnc-blue hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover'"
                    class="btn-interactive flex min-h-[44px] cursor-pointer items-start gap-3 rounded-xl border p-3.5 focus-within:ring-2 focus-within:ring-mnc-blue dark:focus-within:ring-sky-400 {{ $isChecked ? 'border-mnc-navy bg-ws-light-hover ring-1 ring-mnc-navy dark:border-sky-400 dark:bg-[#172554]/50 dark:ring-sky-400' : 'border-ws-light-border bg-ws-light-canvas/60 hover:border-mnc-blue hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover' }}"
                >
                    <input
                        id="{{ $radioId }}"
                        name="service_category"
                        type="radio"
                        value="{{ $category }}"
                        x-model="selectedCategory"
                        @checked($isChecked)
                        required
                        class="mt-0.5 h-4 w-4 shrink-0 border-[#758AA9] text-mnc-navy focus:ring-2 focus:ring-mnc-blue dark:border-[#5271A3] dark:bg-ws-canvas dark:text-sky-400 dark:focus:ring-sky-400"
                    />
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-semibold text-slate-900 dark:text-slate-100">
                            {{ $category }}
                        </span>
                        @if (isset($categoryDescriptions[$category]))
                            <span class="mt-0.5 block text-xs leading-relaxed text-slate-600 dark:text-slate-400">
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
        <label for="{{ $idPrefix }}_title" class="block text-xs font-semibold uppercase tracking-wider text-mnc-navy dark:text-sky-300">
            2. Judul Permintaan Ticket <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
        </label>
        <input
            id="{{ $idPrefix }}_title"
            name="title"
            type="text"
            value="{{ old('title') }}"
            required
            placeholder="{{ $titlePlaceholder }}"
            class="mt-1.5 block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
        />
        <x-input-error class="mt-2" :messages="$errors->get('title')" />
    </div>

    {{-- 3. Pilihan Aplikasi / Web & Sistem yang Dituju via Modal + Search Bar --}}
    <div
        x-data="{
            open: false,
            loading: false,
            errorMessage: '',
            query: '',
            endpoint: @js(route('applications.list')),
            applications: @js($applicationsPayload),
            newSystemOption: {
                id: @js(\App\Models\Ticket::NEW_SYSTEM_APPLICATION_VALUE),
                number: '+',
                isNewSystem: true,
                name: @js(\App\Models\Ticket::NEW_SYSTEM_APPLICATION_NAME),
                description: 'Khusus pengajuan pembuatan aplikasi, sistem, atau website baru yang belum terdaftar.',
            },
            selectedId: @js($resolvedSelectedAppValue),
            init() {
                this.$watch('selectedCategory', (category) => {
                    if (category !== this.newSystemCategory && String(this.selectedId ?? '') === String(this.newSystemValue)) {
                        this.selectedId = null;
                    }
                });
            },
            get allowsNewSystemOption() {
                return this.selectedCategory === this.newSystemCategory || this.selectedCategory === '';
            },
            get availableApplications() {
                if (this.allowsNewSystemOption) {
                    return [this.newSystemOption, ...this.applications];
                }
                return this.applications;
            },
            get selectedApp() {
                if (this.selectedId === null || this.selectedId === '') {
                    return null;
                }
                return this.availableApplications.find((item) => String(item.id) === String(this.selectedId)) || null;
            },
            get filteredApplications() {
                const keyword = this.query.trim().toLowerCase();
                if (!keyword) {
                    return this.availableApplications;
                }
                return this.availableApplications.filter((item) => {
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
                this.selectedId = app.id;
                if (app.isNewSystem && this.selectedCategory === '') {
                    this.selectedCategory = this.newSystemCategory;
                }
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
                            isNewSystem: false,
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
            <label for="{{ $idPrefix }}_application_trigger" class="block text-xs font-semibold uppercase tracking-wider text-mnc-navy dark:text-sky-300">
                3. Aplikasi Terkait <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
            </label>

            @if ($canManageApplications)
                <a
                    href="{{ route('applications.index') }}"
                    class="text-xs font-semibold text-mnc-navy underline-offset-2 hover:text-mnc-blue hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-sky-300"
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
            class="btn-interactive mt-1.5 flex min-h-[48px] w-full items-center justify-between gap-3 rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-left text-sm hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-[#5271A3] dark:bg-ws-canvas dark:hover:border-sky-400 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
        >
            <span class="min-w-0 flex-1">
                <template x-if="selectedApp">
                    <span class="block">
                        <span class="block font-semibold text-slate-900 dark:text-slate-100" x-text="selectedApp.name"></span>
                        <span
                            x-show="selectedApp.description"
                            class="mt-0.5 block truncate text-xs text-slate-600 dark:text-slate-400"
                            x-text="selectedApp.description"
                        ></span>
                    </span>
                </template>
                <template x-if="!selectedApp">
                    <span class="block text-slate-500 dark:text-slate-400">
                        Pilih aplikasi melalui pencarian...
                    </span>
                </template>
            </span>

            <span class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-mnc-navy px-3 py-1.5 text-xs font-semibold text-white dark:bg-mnc-blue">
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
                    class="fixed inset-0 bg-ws-canvas/75"
                ></div>

                <div
                    x-ref="modalPanel"
                    x-on:keydown.tab="trapFocus($event)"
                    class="relative z-10 flex max-h-[88dvh] w-full flex-col overflow-hidden rounded-t-2xl border border-ws-light-border bg-white shadow-md sm:max-w-2xl sm:rounded-2xl dark:border-ws-border dark:bg-ws-surface"
                >
                    {{-- Header Modal --}}
                    <div class="flex items-start justify-between gap-3 border-b border-ws-light-border px-5 py-4 dark:border-ws-border">
                        <div>
                            <h3
                                id="{{ $idPrefix }}_application_modal_title"
                                class="text-base font-semibold text-mnc-navy sm:text-lg dark:text-slate-100"
                            >
                                Pilih Aplikasi Terkait
                            </h3>
                            <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">
                                Cari web/sistem yang dituju berdasarkan nama atau keterangan, atau pilih <span x-show="allowsNewSystemOption" class="font-semibold text-mnc-navy dark:text-sky-300">{{ \App\Models\Ticket::NEW_SYSTEM_APPLICATION_NAME }}</span><span x-show="!allowsNewSystemOption">aplikasi yang terdaftar</span>.
                            </p>
                        </div>

                        <button
                            type="button"
                            x-on:click="closeModal()"
                            aria-label="Tutup modal pilihan aplikasi"
                            class="btn-interactive inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas text-slate-700 hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-slate-200 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                        >
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Search Bar --}}
                    <div class="border-b border-ws-light-border bg-[#EAF1FC] px-5 py-3.5 dark:border-ws-border dark:bg-[#121F38]">
                        <label for="{{ $idPrefix }}_application_search" class="sr-only">
                            Cari nama aplikasi
                        </label>
                        <div class="flex items-center gap-2">
                            <div class="relative flex-1">
                                <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500 dark:text-slate-400">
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
                                    class="block min-h-[42px] w-full rounded-xl border border-[#C9DAF5] bg-white pl-9 pr-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#243B64] dark:bg-[#0B1325] dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                                />
                            </div>

                            <button
                                type="button"
                                x-show="query.trim() !== ''"
                                x-on:click="query = ''; $refs.searchInput.focus()"
                                class="btn-interactive inline-flex min-h-[42px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-white px-3 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover"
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
                            class="rounded-xl border border-rose-600 bg-rose-50 p-3 text-xs text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
                        >
                            <p x-text="errorMessage"></p>
                            <button
                                type="button"
                                x-on:click="refreshApplications(true)"
                                class="btn-interactive mt-2 inline-flex min-h-[36px] items-center rounded-lg border border-rose-700 bg-white px-3 py-1 text-xs font-semibold text-rose-900 hover:bg-rose-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:border-rose-400 dark:bg-ws-surface dark:text-rose-200 dark:hover:bg-ws-hover"
                            >
                                Coba Lagi
                            </button>
                        </div>

                        <div
                            x-show="loading"
                            role="status"
                            aria-live="polite"
                            class="rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-6 text-center dark:border-ws-border dark:bg-ws-canvas/60"
                        >
                            <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                                Memuat daftar aplikasi...
                            </p>
                        </div>

                        <div
                            x-show="!loading && availableApplications.length === 0"
                            class="rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-6 text-center dark:border-ws-border dark:bg-ws-canvas/60"
                        >
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">
                                Belum ada aplikasi yang terdaftar.
                            </p>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                Hubungi Administrator atau Kepala Staff IT untuk menambahkan daftar aplikasi.
                            </p>
                            @if ($canManageApplications)
                                <a
                                    href="{{ route('applications.index') }}"
                                    class="btn-interactive mt-3 inline-flex min-h-[40px] items-center justify-center rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                                >
                                    Buka Manajemen Aplikasi
                                </a>
                            @endif
                        </div>

                        <div
                            x-show="!loading && availableApplications.length > 0 && filteredApplications.length === 0"
                            class="rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-6 text-center dark:border-ws-border dark:bg-ws-canvas/60"
                        >
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">
                                Aplikasi tidak ditemukan.
                            </p>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                Tidak ada aplikasi yang cocok dengan kata kunci "<span class="font-semibold" x-text="query"></span>".
                            </p>
                            <button
                                type="button"
                                x-on:click="query = ''; $refs.searchInput.focus()"
                                class="btn-interactive mt-3 inline-flex min-h-[40px] items-center justify-center rounded-xl border border-ws-light-border bg-white px-4 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover"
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
                            <template x-for="(app, idx) in filteredApplications" :key="String(app.id)">
                                <li x-bind:class="app.isNewSystem ? 'sm:col-span-2' : ''">
                                    <button
                                        type="button"
                                        role="option"
                                        x-bind:aria-selected="(String(selectedId ?? '') === String(app.id)).toString()"
                                        x-on:click="selectApplication(app)"
                                        x-bind:class="String(selectedId ?? '') === String(app.id)
                                            ? 'border-mnc-navy bg-ws-light-hover ring-1 ring-mnc-navy dark:border-sky-400 dark:bg-[#172554]/50 dark:ring-sky-400'
                                            : (app.isNewSystem
                                                ? 'border-amber-600/60 bg-amber-50/70 hover:border-amber-600 hover:bg-amber-50 dark:border-amber-400/50 dark:bg-amber-950/30 dark:hover:border-amber-400 dark:hover:bg-amber-950/50'
                                                : 'border-ws-light-border bg-ws-light-canvas/60 hover:border-mnc-blue hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover')"
                                        class="btn-interactive flex h-full min-h-[64px] w-full items-center gap-3 rounded-xl border px-3.5 py-3 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:focus-visible:ring-sky-400"
                                    >
                                        <span
                                            aria-hidden="true"
                                            x-bind:class="app.isNewSystem
                                                ? 'bg-amber-500 text-slate-950'
                                                : 'bg-mnc-navy text-white dark:bg-mnc-blue'"
                                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full font-mono text-xs font-semibold tabular-nums"
                                            x-text="app.number ?? (idx + 1)"
                                        ></span>

                                        <span class="min-w-0 flex-1">
                                            <span class="block text-sm font-semibold leading-snug text-slate-900 dark:text-slate-100" x-text="app.name"></span>
                                            <span
                                                x-show="app.description"
                                                class="mt-0.5 block line-clamp-1 text-xs text-slate-600 dark:text-slate-400"
                                                x-text="app.description"
                                            ></span>
                                        </span>

                                        <span
                                            x-show="String(selectedId ?? '') === String(app.id)"
                                            class="inline-flex shrink-0 items-center gap-1 rounded-lg bg-amber-400 px-2 py-1 text-[11px] font-semibold text-slate-950"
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
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-ws-light-border bg-ws-light-canvas/60 px-5 py-3 dark:border-ws-border dark:bg-ws-canvas/60">
                        <p class="text-xs text-slate-600 dark:text-slate-400">
                            Menampilkan <span class="font-mono font-semibold text-slate-900 dark:text-slate-100" x-text="filteredApplications.length"></span> dari <span class="font-mono font-semibold text-slate-900 dark:text-slate-100" x-text="availableApplications.length"></span> pilihan
                        </p>

                        <button
                            type="button"
                            x-on:click="closeModal()"
                            class="btn-interactive inline-flex min-h-[40px] items-center justify-center rounded-xl border border-ws-light-border bg-white px-4 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover"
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
        <label for="{{ $idPrefix }}_description" class="block text-xs font-semibold uppercase tracking-wider text-mnc-navy dark:text-sky-300">
            4. Deskripsi Permintaan <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
        </label>
        <textarea
            id="{{ $idPrefix }}_description"
            name="description"
            rows="4"
            required
            placeholder="{{ $descriptionPlaceholder }}"
            class="mt-1.5 block w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
        >{{ old('description') }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('description')" />
    </div>

    <button
        type="submit"
        class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-ws-surface"
    >
        Kirim Ticket
    </button>
</form>
