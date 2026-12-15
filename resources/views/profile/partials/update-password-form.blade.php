<section aria-labelledby="ubah-password-heading">
    <header class="border-b border-ws-light-border pb-3.5 dark:border-ws-border">
        <h2 id="ubah-password-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
            Ubah Kata Sandi
        </h2>
        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
            Gunakan kombinasi kata sandi minimal 8 karakter yang kuat dan tidak digunakan pada layanan lain.
        </p>
    </header>

    <form
        method="post"
        action="{{ route('password.update') }}"
        x-data="{ showCurrent: false, showNew: false, showConfirm: false }"
        class="mt-5 space-y-4"
    >
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
                Kata Sandi Saat Ini
            </label>
            <div class="relative mt-1.5">
                <input
                    id="update_password_current_password"
                    name="current_password"
                    x-bind:type="showCurrent ? 'text' : 'password'"
                    type="password"
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi saat ini"
                    class="block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 py-2.5 pl-3.5 pr-12 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                />
                <button
                    type="button"
                    x-on:click="showCurrent = ! showCurrent"
                    x-bind:aria-pressed="showCurrent.toString()"
                    x-bind:aria-label="showCurrent ? 'Sembunyikan kata sandi saat ini' : 'Tampilkan kata sandi saat ini'"
                    aria-label="Tampilkan kata sandi saat ini"
                    aria-controls="update_password_current_password"
                    class="btn-interactive absolute inset-y-0 right-1 my-auto flex h-9 w-9 items-center justify-center rounded-lg text-slate-600 hover:bg-ws-light-hover hover:text-mnc-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-slate-300 dark:hover:bg-ws-hover dark:hover:text-sky-300"
                >
                    <svg x-show="! showCurrent" aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 4.7A9.8 9.8 0 0 1 12 4.5c6 0 9.75 7.5 9.75 7.5a17 17 0 0 1-3.2 4.2M6.6 6.6C3.9 8.4 2.25 12 2.25 12s3.75 7.5 9.75 7.5a9.6 9.6 0 0 0 5.4-1.6" />
                    </svg>
                    <svg x-show="showCurrent" x-cloak aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
                Kata Sandi Baru
            </label>
            <div class="relative mt-1.5">
                <input
                    id="update_password_password"
                    name="password"
                    x-bind:type="showNew ? 'text' : 'password'"
                    type="password"
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter dan berbeda dari kata sandi lama"
                    class="block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 py-2.5 pl-3.5 pr-12 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                />
                <button
                    type="button"
                    x-on:click="showNew = ! showNew"
                    x-bind:aria-pressed="showNew.toString()"
                    x-bind:aria-label="showNew ? 'Sembunyikan kata sandi baru' : 'Tampilkan kata sandi baru'"
                    aria-label="Tampilkan kata sandi baru"
                    aria-controls="update_password_password"
                    class="btn-interactive absolute inset-y-0 right-1 my-auto flex h-9 w-9 items-center justify-center rounded-lg text-slate-600 hover:bg-ws-light-hover hover:text-mnc-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-slate-300 dark:hover:bg-ws-hover dark:hover:text-sky-300"
                >
                    <svg x-show="! showNew" aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 4.7A9.8 9.8 0 0 1 12 4.5c6 0 9.75 7.5 9.75 7.5a17 17 0 0 1-3.2 4.2M6.6 6.6C3.9 8.4 2.25 12 2.25 12s3.75 7.5 9.75 7.5a9.6 9.6 0 0 0 5.4-1.6" />
                    </svg>
                    <svg x-show="showNew" x-cloak aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
                Konfirmasi Kata Sandi Baru
            </label>
            <div class="relative mt-1.5">
                <input
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    x-bind:type="showConfirm ? 'text' : 'password'"
                    type="password"
                    autocomplete="new-password"
                    placeholder="Ulangi kata sandi baru"
                    class="block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 py-2.5 pl-3.5 pr-12 text-sm text-slate-900 placeholder:text-slate-500 focus:border-mnc-blue focus:bg-white focus:outline-none focus:ring-2 focus:ring-mnc-blue/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-sky-400 dark:focus:ring-sky-400/30"
                />
                <button
                    type="button"
                    x-on:click="showConfirm = ! showConfirm"
                    x-bind:aria-pressed="showConfirm.toString()"
                    x-bind:aria-label="showConfirm ? 'Sembunyikan konfirmasi kata sandi baru' : 'Tampilkan konfirmasi kata sandi baru'"
                    aria-label="Tampilkan konfirmasi kata sandi baru"
                    aria-controls="update_password_password_confirmation"
                    class="btn-interactive absolute inset-y-0 right-1 my-auto flex h-9 w-9 items-center justify-center rounded-lg text-slate-600 hover:bg-ws-light-hover hover:text-mnc-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:text-slate-300 dark:hover:bg-ws-hover dark:hover:text-sky-300"
                >
                    <svg x-show="! showConfirm" aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 4.7A9.8 9.8 0 0 1 12 4.5c6 0 9.75 7.5 9.75 7.5a17 17 0 0 1-3.2 4.2M6.6 6.6C3.9 8.4 2.25 12 2.25 12s3.75 7.5 9.75 7.5a9.6 9.6 0 0 0 5.4-1.6" />
                    </svg>
                    <svg x-show="showConfirm" x-cloak aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-2">
            <button
                type="submit"
                class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
            >
                Perbarui Kata Sandi
            </button>

            @if (session('status') === 'password-updated')
                <p
                    role="status"
                    aria-live="polite"
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition.opacity.duration.200ms
                    x-init="setTimeout(() => show = false, 4000)"
                    class="text-xs font-semibold text-emerald-800 dark:text-emerald-300"
                >
                    Kata sandi berhasil diperbarui.
                </p>
            @endif
        </div>
    </form>
</section>
