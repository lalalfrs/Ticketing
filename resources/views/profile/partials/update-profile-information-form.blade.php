<section aria-labelledby="informasi-profil-heading">
    <header class="border-b border-ws-light-border pb-3.5 dark:border-ws-border">
        <h2 id="informasi-profil-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
            Informasi Dasar Profil
        </h2>
        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
            Perbarui nama lengkap, username login, dan alamat email akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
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
                class="mt-1.5 block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
            />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="username" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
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
                class="mt-1.5 block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
            />
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                Gunakan huruf kecil, angka, titik, tanda hubung, atau garis bawah tanpa spasi.
            </p>
            <x-input-error class="mt-2" :messages="$errors->get('username')" />
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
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
                class="mt-1.5 block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
            />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-xl border border-amber-600/50 bg-amber-50 p-3 dark:border-amber-500/50 dark:bg-amber-950/50">
                    <p class="text-xs text-amber-900 dark:text-amber-200">
                        Alamat email Anda belum diverifikasi.
                        <button
                            form="send-verification"
                            type="submit"
                            class="btn-interactive ml-1 inline-flex min-h-[38px] items-center rounded-lg px-2 font-semibold underline focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue"
                        >
                            Kirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-xs font-medium text-emerald-800 dark:text-emerald-300">
                            Tautan verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-2">
            <button
                type="submit"
                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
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
                    class="text-xs font-semibold text-emerald-800 dark:text-emerald-300"
                >
                    Data profil berhasil disimpan.
                </p>
            @endif
        </div>
    </form>
</section>
