<section aria-labelledby="informasi-profil-heading">
    <header class="border-b border-line pb-4 dark:border-slate-800">
        <h2 id="informasi-profil-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
            Informasi Dasar Profil
        </h2>
        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
            Perbarui nama lengkap, username login, dan alamat email akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-sm font-medium text-ink dark:text-slate-200">
                Nama Lengkap
            </label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Nama lengkap Anda"
                class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
            />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="username" class="block text-sm font-medium text-ink dark:text-slate-200">
                Username Login (ID Pengguna)
            </label>
            <input
                id="username"
                name="username"
                type="text"
                value="{{ old('username', $user->username) }}"
                required
                autocomplete="username"
                placeholder="username_anda"
                class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
            />
            <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                Gunakan huruf kecil, angka, titik, tanda hubung, atau garis bawah tanpa spasi.
            </p>
            <x-input-error class="mt-2" :messages="$errors->get('username')" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-ink dark:text-slate-200">
                Alamat Email
            </label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="email"
                placeholder="email@institusi.ac.id"
                class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white dark:focus:border-sky-400 dark:focus:ring-sky-400"
            />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-sm border border-amber-600/60 bg-amber-50 p-3 dark:border-amber-500/60 dark:bg-amber-950/50">
                    <p class="text-sm text-amber-900 dark:text-amber-200">
                        Alamat email Anda belum diverifikasi.
                        <button
                            form="send-verification"
                            type="submit"
                            class="btn-interactive ml-1 inline-flex min-h-[44px] items-center rounded-sm px-2 font-semibold underline focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                        >
                            Kirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-emerald-800 dark:text-emerald-300">
                            Tautan verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-2">
            <button
                type="submit"
                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300 dark:focus-visible:ring-sky-300 dark:focus-visible:ring-offset-slate-900"
            >
                Simpan Perubahan Profil
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    role="status"
                    aria-live="polite"
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition.opacity.duration.200ms
                    x-init="setTimeout(() => show = false, 4000)"
                    class="text-sm font-medium text-emerald-800 dark:text-emerald-300"
                >
                    Data profil berhasil disimpan.
                </p>
            @endif
        </div>
    </form>
</section>
