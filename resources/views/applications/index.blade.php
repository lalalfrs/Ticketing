@php
    $isAdmin = Auth::user()?->isAdmin();
    $roleBadge = $isAdmin ? 'Administrator' : 'Kepala Staff IT';
@endphp

<x-app-layout title="Manajemen Aplikasi">
    <x-slot name="header">
        <x-page-banner
            title="Manajemen Aplikasi"
            subtitle="Kelola daftar aplikasi dan sistem yang tampil pada modal pilihan aplikasi di formulir pembuatan ticket."
            :badge="$roleBadge"
        >
            <x-slot name="actions">
                @if (! $isAdmin)
                    <a
                        href="{{ route('it-head.tickets.create') }}"
                        class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                    >
                        + Buat Ticket
                    </a>
                @endif
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    â† Kembali ke Dashboard
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    @if (session('status'))
        <div
            role="status"
            aria-live="polite"
            class="mb-5 rounded-xl border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
        >
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->updateApplication->any())
        <div
            role="alert"
            class="mb-5 rounded-xl border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            Gagal memperbarui aplikasi: {{ $errors->updateApplication->first() }}
        </div>
    @endif

    <div class="space-y-5">
        {{-- Form Tambah Aplikasi (Full Width sesuai permintaan pengguna) --}}
        <section
            aria-labelledby="tambah-aplikasi-heading"
            class="w-full rounded-2xl border border-ws-light-border bg-white p-5 sm:p-6 dark:border-ws-border dark:bg-ws-surface"
        >
            <div class="border-b border-ws-light-border pb-3.5 dark:border-ws-border">
                <h2 id="tambah-aplikasi-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                    Tambah Aplikasi Baru
                </h2>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                    Aplikasi yang ditambahkan akan langsung muncul pada pencarian aplikasi saat pengguna membuat ticket.
                </p>
            </div>

            <form method="POST" action="{{ route('applications.store') }}" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="app_name" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
                        Nama Aplikasi <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="app_name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        maxlength="100"
                        autocomplete="off"
                        placeholder="Contoh: Sistem Informasi Perpustakaan, Sistem E-Learning"
                        class="mt-1.5 block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <label for="app_description" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
                        Deskripsi Singkat (Opsional)
                    </label>
                    <textarea
                        id="app_description"
                        name="description"
                        rows="3"
                        maxlength="255"
                        placeholder="Keterangan singkat agar pengguna mudah mengenali aplikasi saat mencari..."
                        class="mt-1.5 block w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                    >{{ old('description') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <button
                    type="submit"
                    class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                >
                    Simpan Aplikasi
                </button>
            </form>
        </section>

        {{-- Daftar Aplikasi Terdaftar (Di bawah form, Contrasting Framed Panel full width) --}}
        <section
            aria-labelledby="daftar-aplikasi-heading"
            class="w-full rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
        >
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 id="daftar-aplikasi-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                            Daftar Aplikasi Terdaftar
                        </h2>
                        <span class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300">
                            {{ $totalApplications }}
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                        Total {{ $totalApplications }} aplikasi tersedia untuk dipilih pada formulir ticket.
                    </p>
                </div>

                <form method="GET" action="{{ route('applications.index') }}" class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                    <label for="search_application" class="sr-only">Cari aplikasi</label>
                    <input
                        id="search_application"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Cari nama atau deskripsi..."
                        class="block h-10 min-w-0 flex-1 rounded-xl border border-[#C9DAF5] bg-white px-3.5 py-2 text-xs text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:outline-none focus:ring-1 focus:ring-mnc-blue sm:w-64 dark:border-[#243B64] dark:bg-[#0B1325] dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    />
                    <button
                        type="submit"
                        class="btn-interactive inline-flex h-10 shrink-0 items-center justify-center rounded-xl bg-mnc-navy px-4 text-xs font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:bg-mnc-blue dark:hover:bg-blue-600"
                    >
                        Cari
                    </button>
                    @if ($search !== '')
                        <a
                            href="{{ route('applications.index') }}"
                            class="btn-interactive inline-flex h-10 shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-white px-3.5 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-surface dark:text-sky-300"
                        >
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            @if ($totalApplications === 0)
                <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                        Belum ada aplikasi yang terdaftar.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Isi formulir Tambah Aplikasi Baru di atas agar pengguna dapat memilih aplikasi saat membuat ticket.
                    </p>
                </div>
            @elseif ($applications->isEmpty())
                <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                        Tidak ada aplikasi yang cocok dengan pencarian "{{ $search }}".
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Coba gunakan kata kunci lain atau tampilkan kembali seluruh daftar aplikasi.
                    </p>
                    <a
                        href="{{ route('applications.index') }}"
                        class="btn-interactive mt-4 inline-flex min-h-[38px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-surface dark:text-sky-300"
                    >
                        Tampilkan Semua Aplikasi
                    </a>
                </div>
            @else
                <div class="mt-4 grid grid-cols-1 gap-3.5 md:grid-cols-2">
                    @foreach ($applications as $application)
                        <article class="flex flex-col justify-between gap-3 rounded-xl border border-[#D6E2F5] bg-white p-4 transition-colors hover:border-mnc-blue dark:border-[#22365A] dark:bg-[#0B1325] dark:hover:border-sky-400">
                            <div class="flex min-w-0 items-start gap-3">
                                <span
                                    aria-hidden="true"
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-mnc-navy font-mono text-xs font-semibold tabular-nums text-white dark:bg-mnc-blue"
                                >
                                    {{ $loop->iteration }}
                                </span>
                                <div class="min-w-0 flex-1 space-y-1">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <h3 class="break-words text-sm font-semibold text-slate-900 dark:text-slate-100">
                                            {{ $application->name }}
                                        </h3>
                                        <span class="inline-flex rounded-full border border-ws-light-border bg-ws-light-canvas px-2.5 py-0.5 font-mono text-[11px] font-semibold tabular-nums text-mnc-navy dark:border-ws-border dark:bg-ws-surface dark:text-sky-300">
                                            {{ $application->tickets_count }} ticket terkait
                                        </span>
                                    </div>

                                    <p class="break-words text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                                        {{ $application->description ?: 'Tidak ada deskripsi tambahan.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-2 border-t border-ws-light-border pt-3 dark:border-ws-border">
                                <button
                                    type="button"
                                    x-data=""
                                    x-on:click.prevent="$dispatch('open-modal', 'edit-application-{{ $application->id }}')"
                                    class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-1.5 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover"
                                >
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    x-data=""
                                    x-on:click.prevent="$dispatch('open-modal', 'delete-application-{{ $application->id }}')"
                                    class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-xl bg-rose-700 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                >
                                    Hapus
                                </button>

                                {{-- Modal Edit Aplikasi --}}
                                <x-modal name="edit-application-{{ $application->id }}" focusable>
                                    <form method="POST" action="{{ route('applications.update', $application) }}" class="p-6 dark:bg-ws-surface">
                                        @csrf
                                        @method('PATCH')

                                        <h2 class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                                            Edit Aplikasi
                                        </h2>
                                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                                            Perubahan nama aplikasi akan langsung berlaku pada pilihan formulir ticket.
                                        </p>

                                        <div class="mt-4 space-y-4">
                                            <div>
                                                <label for="edit_app_name_{{ $application->id }}" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
                                                    Nama Aplikasi <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
                                                </label>
                                                <input
                                                    id="edit_app_name_{{ $application->id }}"
                                                    name="name"
                                                    type="text"
                                                    value="{{ $application->name }}"
                                                    required
                                                    maxlength="100"
                                                    class="mt-1.5 block min-h-[42px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2 text-sm text-slate-900 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                                                />
                                            </div>

                                            <div>
                                                <label for="edit_app_description_{{ $application->id }}" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
                                                    Deskripsi Singkat (Opsional)
                                                </label>
                                                <textarea
                                                    id="edit_app_description_{{ $application->id }}"
                                                    name="description"
                                                    rows="3"
                                                    maxlength="255"
                                                    class="mt-1.5 block w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2 text-sm text-slate-900 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                                                >{{ $application->description }}</textarea>
                                            </div>
                                        </div>

                                        <div class="mt-6 flex flex-wrap justify-end gap-2.5">
                                            <button
                                                type="button"
                                                x-on:click="$dispatch('close')"
                                                class="btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-canvas dark:text-slate-200 dark:hover:bg-ws-hover"
                                            >
                                                Batal
                                            </button>

                                            <button
                                                type="submit"
                                                class="btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                                            >
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                </x-modal>

                                {{-- Modal Konfirmasi Hapus Aplikasi --}}
                                <x-modal name="delete-application-{{ $application->id }}" focusable>
                                    <form method="POST" action="{{ route('applications.destroy', $application) }}" class="p-6 dark:bg-ws-surface">
                                        @csrf
                                        @method('DELETE')

                                        <h2 class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                                            Konfirmasi Hapus Aplikasi
                                        </h2>

                                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                                            Apakah Anda yakin ingin menghapus aplikasi <span class="font-semibold text-slate-900 dark:text-white">{{ $application->name }}</span> dari daftar pilihan?
                                            @if ($application->tickets_count > 0)
                                                Catatan nama aplikasi pada {{ $application->tickets_count }} ticket yang sudah dibuat tetap tersimpan.
                                            @endif
                                        </p>

                                        <div class="mt-6 flex flex-wrap justify-end gap-2.5">
                                            <button
                                                type="button"
                                                x-on:click="$dispatch('close')"
                                                class="btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-canvas dark:text-slate-200 dark:hover:bg-ws-hover"
                                            >
                                                Tidak
                                            </button>

                                            <button
                                                type="submit"
                                                class="btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                            >
                                                Ya, Hapus Aplikasi
                                            </button>
                                        </div>
                                    </form>
                                </x-modal>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
