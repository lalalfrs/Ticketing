<section aria-labelledby="hapus-akun-heading" class="space-y-4">
    <header class="border-b border-ws-light-border pb-3.5 dark:border-ws-border">
        <h2 id="hapus-akun-heading" class="text-base font-semibold text-rose-800 dark:text-rose-300">
            Penghapusan Akun
        </h2>
        <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-400">
            Menghapus akun akan mencabut akses portal secara permanen beserta data sesi yang terkait dengan akun ini.
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="btn-interactive inline-flex min-h-[42px] w-full items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
    >
        Hapus Akun Permanen
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 dark:bg-ws-surface">
            @csrf
            @method('delete')

            <h2 class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                Konfirmasi Penghapusan Akun
            </h2>

            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                Tindakan ini tidak dapat dibatalkan. Masukkan kata sandi akun Anda untuk mengonfirmasi penghapusan permanen.
            </p>

            <div class="mt-4">
                <label for="delete_account_password" class="block text-xs font-semibold text-slate-800 dark:text-slate-200">
                    Kata Sandi Konfirmasi
                </label>

                <input
                    id="delete_account_password"
                    name="password"
                    type="password"
                    placeholder="Masukkan kata sandi Anda"
                    class="mt-1.5 block min-h-[44px] w-full rounded-xl border border-[#758AA9] bg-ws-light-canvas/60 px-3.5 py-2.5 text-sm text-slate-900 focus:border-rose-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-700/30 dark:border-[#5271A3] dark:bg-ws-canvas dark:text-slate-100 dark:focus:border-rose-400 dark:focus:ring-rose-400/30"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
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
                    class="btn-interactive inline-flex min-h-[42px] items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                >
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
