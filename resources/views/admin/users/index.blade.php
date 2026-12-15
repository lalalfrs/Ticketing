<x-app-layout title="Manajemen Pengguna">
    <x-slot name="header">
        <x-page-banner
            title="Manajemen Pengguna"
            subtitle="Lihat semua akun pengguna yang ada, tambahkan akun baru, atau hapus akun dengan validasi."
            badge="Administrator"
        >
            <x-slot name="actions">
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

    @if ($errors->has('delete_user'))
        <div
            role="alert"
            class="mb-5 rounded-xl border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ $errors->first('delete_user') }}
        </div>
    @endif

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12">
        {{-- Left Column: Tambahkan Akun --}}
        <section
            aria-labelledby="tambah-akun-heading"
            class="min-w-0 rounded-2xl border border-ws-light-border bg-white p-5 sm:p-6 xl:col-span-5 dark:border-ws-border dark:bg-ws-surface"
        >
            <div class="border-b border-ws-light-border pb-3.5 dark:border-ws-border">
                <h2 id="tambah-akun-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                    Tambahkan Akun
                </h2>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                    Masukkan nama pengguna, password, dan role agar akun langsung siap digunakan.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="username" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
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
                        class="mt-1.5 block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('username')" />
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
                        Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="mt-1.5 block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('password')" />
                </div>

                <div>
                    <label for="role" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
                        Role
                    </label>
                    <select
                        id="role"
                        name="role"
                        required
                        class="mt-1.5 block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                    >
                        <option value="">Pilih role...</option>
                        <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected(old('role') === \App\Models\User::ROLE_ADMIN)>Admin</option>
                        <option value="{{ \App\Models\User::ROLE_HEAD_OF_IT }}" @selected(old('role') === \App\Models\User::ROLE_HEAD_OF_IT)>Kepala Staff IT</option>
                        <option value="{{ \App\Models\User::ROLE_DEWAN }}" @selected(old('role') === \App\Models\User::ROLE_DEWAN)>Kepala KSR</option>
                        <option value="{{ \App\Models\User::ROLE_STAFF }}" @selected(old('role') === \App\Models\User::ROLE_STAFF)>Staff</option>
                        <option value="{{ \App\Models\User::ROLE_USER }}" @selected(old('role') === \App\Models\User::ROLE_USER)>User</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('role')" />
                </div>

                <button
                    type="submit"
                    class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                >
                    Tambahkan Akun
                </button>
            </form>
        </section>

        {{-- Right Column: Contrasting Framed Panel for All Registered Users --}}
        <section
            aria-labelledby="daftar-user-heading"
            class="min-w-0 rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 xl:col-span-7 dark:border-[#243B64] dark:bg-[#121F38]"
        >
            <div class="flex items-center gap-2.5">
                <h2 id="daftar-user-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                    Semua Pengguna Terdaftar
                </h2>
                <span class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300">
                    {{ $users->count() }}
                </span>
            </div>

            @if ($users->isEmpty())
                <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Belum ada akun pengguna terdaftar.
                    </p>
                </div>
            @else
                <div class="mt-4 space-y-3">
                    @foreach ($users as $managedUser)
                        <article class="flex flex-col gap-3 rounded-xl border border-[#D6E2F5] bg-white p-4 sm:flex-row sm:items-center sm:justify-between dark:border-[#22365A] dark:bg-[#0B1325]">
                            <div class="flex min-w-0 items-center gap-3.5">
                                <span
                                    aria-hidden="true"
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-mnc-navy text-xs font-semibold text-white dark:bg-mnc-blue"
                                >
                                    {{ strtoupper(substr($managedUser->name, 0, 2)) }}
                                </span>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">
                                            {{ $managedUser->name }}
                                        </p>
                                        <span class="inline-flex rounded-full border border-ws-light-border bg-ws-light-canvas px-2.5 py-0.5 text-[11px] font-semibold text-mnc-navy dark:border-ws-border dark:bg-ws-surface dark:text-sky-300">
                                            {{ $managedUser->isDewan() ? 'KEPALA KSR' : strtoupper($managedUser->role ?: ($managedUser->isAdmin() ? 'admin' : 'user')) }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 truncate font-mono text-xs text-slate-500 dark:text-slate-400">
                                        Username: {{ $managedUser->username }} Â· {{ $managedUser->email }}
                                    </p>
                                </div>
                            </div>

                            <div class="shrink-0">
                                @if (Auth::id() === $managedUser->id)
                                    <span class="inline-flex min-h-[38px] items-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 text-xs font-semibold text-slate-600 dark:border-ws-border dark:bg-ws-surface dark:text-slate-300">
                                        Akun Anda
                                    </span>
                                @else
                                    <button
                                        type="button"
                                        x-data=""
                                        x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-user-{{ $managedUser->id }}')"
                                        class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-xl bg-rose-700 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                    >
                                        Hapus Akun
                                    </button>

                                    <x-modal name="confirm-delete-user-{{ $managedUser->id }}" focusable>
                                        <form method="POST" action="{{ route('admin.users.destroy', $managedUser) }}" class="p-6 dark:bg-ws-surface">
                                            @csrf
                                            @method('DELETE')

                                            <h2 class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                                                Validasi Penghapusan Akun
                                            </h2>

                                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                                                Apakah Anda yakin ingin menghapus akun <span class="font-semibold text-slate-900 dark:text-white">{{ $managedUser->username }}</span>?
                                            </p>

                                            <div class="mt-6 flex flex-wrap justify-end gap-2.5">
                                                <button
                                                    type="button"
                                                    x-on:click="$dispatch('close')"
                                                    class="btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-slate-200 dark:hover:bg-ws-hover"
                                                >
                                                    Tidak
                                                </button>

                                                <button
                                                    type="submit"
                                                    class="btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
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
