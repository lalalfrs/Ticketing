<section aria-labelledby="hapus-akun-heading" class="space-y-5">
    <header class="border-b border-line pb-4 dark:border-slate-800">
        <h2 id="hapus-akun-heading" class="text-lg font-semibold text-rose-800 dark:text-rose-300">
            Penghapusan Akun
        </h2>
        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
            Menghapus akun akan mencabut akses portal secara permanen beserta data sesi yang terkait dengan akun ini.
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 focus-visible:ring-offset-2 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
    >
        Hapus Akun Permanen
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 dark:bg-slate-900">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold text-ink dark:text-white">
                Konfirmasi Penghapusan Akun
            </h2>

            <p class="mt-2 text-sm text-ink-secondary dark:text-slate-300">
                Tindakan ini tidak dapat dibatalkan. Masukkan kata sandi akun Anda untuk mengonfirmasi penghapusan permanen.
            </p>

            <div class="mt-5">
                <label for="delete_account_password" class="block text-sm font-medium text-ink dark:text-slate-200">
                    Kata Sandi Konfirmasi
                </label>

                <input
                    id="delete_account_password"
                    name="password"
                    type="password"
                    placeholder="Masukkan kata sandi Anda"
                    class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3.5 py-2.5 text-sm text-ink shadow-sm focus:border-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-700 dark:border-slate-400 dark:bg-slate-950 dark:text-white"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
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
                    class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                >
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
