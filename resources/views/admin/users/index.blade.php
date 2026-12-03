<x-app-layout title="Manajemen Pengguna">
    <x-slot name="header">
        <div class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:p-8 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 border-b-2 border-primary pb-5 sm:flex-row sm:items-center sm:justify-between dark:border-sky-400">
                <div class="space-y-1.5">
                    <h1 class="text-xl font-semibold tracking-tight text-primary sm:text-2xl lg:text-[28px] dark:text-white">
                        Manajemen Pengguna
                    </h1>
                    <p class="text-sm text-ink-secondary md:text-base dark:text-slate-300">
                        Lihat semua akun pengguna yang ada, tambahkan akun baru, atau hapus akun dengan validasi.
                    </p>
                </div>

                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                >
                    Kembali ke Dashboard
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

    @if ($errors->has('delete_user'))
        <div
            role="alert"
            class="mb-6 rounded-md border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ $errors->first('delete_user') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8">
        {{-- Branch 1: Tambahkan akun -> Input nama pengguna -> Input password -> Input role --}}
        <section
            aria-labelledby="tambah-akun-heading"
            class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:col-span-5 dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="tambah-akun-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Tambahkan Akun
                </h2>
                <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                    Masukkan nama pengguna, password, dan role agar akun langsung siap digunakan.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="mt-5 space-y-5">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-medium text-ink dark:text-slate-200">
                        Nama Pengguna
                    </label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username') }}"
                        required
                        autocomplete="off"
                        placeholder="contoh: staff_baru"
                        class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('username')" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-ink dark:text-slate-200">
                        Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('password')" />
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-ink dark:text-slate-200">
                        Role
                    </label>
                    <select
                        id="role"
                        name="role"
                        required
                        class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
                    >
                        <option value="">Pilih role...</option>
                        <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected(old('role') === \App\Models\User::ROLE_ADMIN)>Admin</option>
                        <option value="{{ \App\Models\User::ROLE_STAFF }}" @selected(old('role') === \App\Models\User::ROLE_STAFF)>Staff</option>
                        <option value="{{ \App\Models\User::ROLE_USER }}" @selected(old('role') === \App\Models\User::ROLE_USER)>User</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('role')" />
                </div>

                <button
                    type="submit"
                    class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300 dark:focus-visible:ring-sky-300 dark:focus-visible:ring-offset-slate-900"
                >
                    Tambahkan Akun
                </button>
            </form>
        </section>

        {{-- Admin dapat melihat semua user yang ada + Branch 2: Hapus akun -> Validasi apakah yakin --}}
        <section
            aria-labelledby="daftar-user-heading"
            class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:col-span-7 dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="daftar-user-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Semua Pengguna Terdaftar
                </h2>
                <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                    Daftar seluruh akun pengguna yang ada pada sistem.
                </p>
            </div>

            @if ($users->isEmpty())
                <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-medium text-ink dark:text-slate-100">
                        Belum ada akun pengguna terdaftar.
                    </p>
                </div>
            @else
                <div class="mt-5 space-y-4">
                    @foreach ($users as $managedUser)
                        <article class="flex flex-col gap-4 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                            <div class="flex min-w-0 items-center gap-3.5">
                                <span
                                    aria-hidden="true"
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-slate-400 bg-primary-soft text-xs font-semibold text-primary dark:border-slate-500 dark:bg-slate-800 dark:text-sky-300"
                                >
                                    {{ strtoupper(substr($managedUser->name, 0, 2)) }}
                                </span>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="truncate text-sm font-semibold text-ink dark:text-white">
                                            {{ $managedUser->name }}
                                        </p>
                                        <span class="inline-flex rounded-sm border border-primary/30 bg-primary-soft px-2 py-0.5 text-xs font-semibold text-primary dark:border-sky-400/40 dark:bg-slate-700 dark:text-sky-300">
                                            {{ strtoupper($managedUser->role ?: ($managedUser->isAdmin() ? 'admin' : 'user')) }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 truncate text-xs text-slate-600 dark:text-slate-300">
                                        Username: {{ $managedUser->username }} · {{ $managedUser->email }}
                                    </p>
                                </div>
                            </div>

                            <div class="shrink-0">
                                @if (Auth::id() === $managedUser->id)
                                    <span class="inline-flex min-h-[44px] items-center rounded-md border border-slate-400 bg-white px-3.5 text-xs font-semibold text-slate-600 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-300">
                                        Akun Anda
                                    </span>
                                @else
                                    <button
                                        type="button"
                                        x-data=""
                                        x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-user-{{ $managedUser->id }}')"
                                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                    >
                                        Hapus Akun
                                    </button>

                                    <x-modal name="confirm-delete-user-{{ $managedUser->id }}" focusable>
                                        <form method="POST" action="{{ route('admin.users.destroy', $managedUser) }}" class="p-6 dark:bg-slate-900">
                                            @csrf
                                            @method('DELETE')

                                            <h2 class="text-lg font-semibold text-ink dark:text-white">
                                                Validasi Penghapusan Akun
                                            </h2>

                                            <p class="mt-2 text-sm text-ink-secondary dark:text-slate-300">
                                                Apakah Anda yakin ingin menghapus akun <span class="font-semibold text-ink dark:text-white">{{ $managedUser->username }}</span>?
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
                                                    Ya, Hapus Akun
                                                </button>
                                            </div>
                                        </form>
                                    </x-modal>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
