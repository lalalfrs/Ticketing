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
                        class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    >
                        Buat Ticket
                    </a>
                @endif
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

    @if ($errors->updateApplication->any())
        <div
            role="alert"
            class="mb-6 rounded-md border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            Gagal memperbarui aplikasi: {{ $errors->updateApplication->first() }}
        </div>
    @endif

    <div class="space-y-6 lg:space-y-8">
        {{-- Form Tambah Aplikasi (Full Width) --}}
        <section
            aria-labelledby="tambah-aplikasi-heading"
            class="w-full rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="tambah-aplikasi-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Tambah Aplikasi Baru
                </h2>
                <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                    Aplikasi yang ditambahkan akan langsung muncul pada pencarian aplikasi saat pengguna membuat ticket.
                </p>
            </div>

            <form method="POST" action="{{ route('applications.store') }}" class="mt-5 space-y-5">
                @csrf

                <div>
                    <label for="app_name" class="block text-sm font-semibold text-ink dark:text-slate-100">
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
                        class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-slate-500 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <label for="app_description" class="block text-sm font-semibold text-ink dark:text-slate-100">
                        Deskripsi Singkat (Opsional)
                    </label>
                    <textarea
                        id="app_description"
                        name="description"
                        rows="3"
                        maxlength="255"
                        placeholder="Keterangan singkat agar pengguna mudah mengenali aplikasi saat mencari..."
                        class="mt-1.5 block w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-slate-500 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    >{{ old('description') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <button
                    type="submit"
                    class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300 dark:focus-visible:ring-sky-300 dark:focus-visible:ring-offset-slate-900"
                >
                    Simpan Aplikasi
                </button>
            </form>
        </section>

        {{-- Daftar Aplikasi + Search + Edit/Delete (Di bawah form, full width) --}}
        <section
            aria-labelledby="daftar-aplikasi-heading"
            class="w-full rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="flex flex-col gap-4 border-b border-line pb-4 sm:flex-row sm:items-end sm:justify-between dark:border-slate-800">
                <div>
                    <h2 id="daftar-aplikasi-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                        Daftar Aplikasi Terdaftar
                    </h2>
                    <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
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
                        class="block min-h-[44px] min-w-0 flex-1 rounded-sm border border-slate-500 bg-white px-3.5 py-2 text-sm text-ink placeholder:text-slate-500 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary sm:w-72 dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    />
                    <button
                        type="submit"
                        class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                    >
                        Cari
                    </button>
                    @if ($search !== '')
                        <a
                            href="{{ route('applications.index') }}"
                            class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-slate-500 bg-white px-3.5 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                        >
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            @if ($totalApplications === 0)
                <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-semibold text-ink dark:text-white">
                        Belum ada aplikasi yang terdaftar.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                        Isi formulir Tambah Aplikasi Baru di atas agar pengguna dapat memilih aplikasi saat membuat ticket.
                    </p>
                </div>
            @elseif ($applications->isEmpty())
                <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-semibold text-ink dark:text-white">
                        Tidak ada aplikasi yang cocok dengan pencarian "{{ $search }}".
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                        Coba gunakan kata kunci lain atau tampilkan kembali seluruh daftar aplikasi.
                    </p>
                    <a
                        href="{{ route('applications.index') }}"
                        class="btn-interactive mt-4 inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-xs font-semibold text-ink hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800"
                    >
                        Tampilkan Semua Aplikasi
                    </a>
                </div>
            @else
                <div class="mt-5 space-y-3">
                    @foreach ($applications as $application)
                        <article class="flex flex-col gap-4 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                            <div class="flex min-w-0 items-start gap-3.5">
                                <span
                                    aria-hidden="true"
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary font-mono text-xs font-semibold tabular-nums text-white dark:bg-[#1D4ED8]/35 dark:text-sky-200"
                                >
                                    {{ $loop->iteration }}
                                </span>
                                <div class="min-w-0 space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="break-words text-base font-semibold text-ink dark:text-white">
                                            {{ $application->name }}
                                        </h3>
                                        <span class="inline-flex rounded-sm border border-primary/30 bg-primary-soft px-2 py-0.5 text-xs font-medium text-primary dark:border-sky-400/40 dark:bg-slate-700 dark:text-sky-300">
                                            {{ $application->tickets_count }} ticket terkait
                                        </span>
                                    </div>

                                    <p class="break-words text-sm text-ink-secondary dark:text-slate-300">
                                        {{ $application->description ?: 'Tidak ada deskripsi tambahan.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex shrink-0 flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    x-data=""
                                    x-on:click.prevent="$dispatch('open-modal', 'edit-application-{{ $application->id }}')"
                                    class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-semibold text-ink hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-700"
                                >
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    x-data=""
                                    x-on:click.prevent="$dispatch('open-modal', 'delete-application-{{ $application->id }}')"
                                    class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                >
                                    Hapus
                                </button>

                                {{-- Modal Edit Aplikasi --}}
                                <x-modal name="edit-application-{{ $application->id }}" focusable>
                                    <form method="POST" action="{{ route('applications.update', $application) }}" class="p-6 dark:bg-slate-900">
                                        @csrf
                                        @method('PATCH')

                                        <h2 class="text-lg font-semibold text-ink dark:text-white">
                                            Edit Aplikasi
                                        </h2>
                                        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                                            Perubahan nama aplikasi akan langsung berlaku pada pilihan formulir ticket.
                                        </p>

                                        <div class="mt-5 space-y-4">
                                            <div>
                                                <label for="edit_app_name_{{ $application->id }}" class="block text-sm font-semibold text-ink dark:text-slate-100">
                                                    Nama Aplikasi <span class="text-rose-700 dark:text-rose-400" aria-hidden="true">*</span>
                                                </label>
                                                <input
                                                    id="edit_app_name_{{ $application->id }}"
                                                    name="name"
                                                    type="text"
                                                    value="{{ $application->name }}"
                                                    required
                                                    maxlength="100"
                                                    class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
                                                />
                                            </div>

                                            <div>
                                                <label for="edit_app_description_{{ $application->id }}" class="block text-sm font-semibold text-ink dark:text-slate-100">
                                                    Deskripsi Singkat (Opsional)
                                                </label>
                                                <textarea
                                                    id="edit_app_description_{{ $application->id }}"
                                                    name="description"
                                                    rows="3"
                                                    maxlength="255"
                                                    class="mt-1.5 block w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
                                                >{{ $application->description }}</textarea>
                                            </div>
                                        </div>

                                        <div class="mt-6 flex flex-wrap justify-end gap-3">
                                            <button
                                                type="button"
                                                x-on:click="$dispatch('close')"
                                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                                            >
                                                Batal
                                            </button>

                                            <button
                                                type="submit"
                                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                                            >
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                </x-modal>

                                {{-- Modal Konfirmasi Hapus Aplikasi --}}
                                <x-modal name="delete-application-{{ $application->id }}" focusable>
                                    <form method="POST" action="{{ route('applications.destroy', $application) }}" class="p-6 dark:bg-slate-900">
                                        @csrf
                                        @method('DELETE')

                                        <h2 class="text-lg font-semibold text-ink dark:text-white">
                                            Konfirmasi Hapus Aplikasi
                                        </h2>

                                        <p class="mt-2 text-sm text-ink-secondary dark:text-slate-300">
                                            Apakah Anda yakin ingin menghapus aplikasi <span class="font-semibold text-ink dark:text-white">{{ $application->name }}</span> dari daftar pilihan?
                                            @if ($application->tickets_count > 0)
                                                Catatan nama aplikasi pada {{ $application->tickets_count }} ticket yang sudah dibuat tetap tersimpan.
                                            @endif
                                        </p>

                                        <div class="mt-6 flex flex-wrap justify-end gap-3">
                                            <button
                                                type="button"
                                                x-on:click="$dispatch('close')"
                                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                                            >
                                                Tidak
                                            </button>

                                            <button
                                                type="submit"
                                                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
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
