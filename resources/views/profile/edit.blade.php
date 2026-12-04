<x-app-layout title="Edit Profil">
    <x-slot name="header">
        <x-page-banner
            title="Pengaturan & Edit Profil"
            subtitle="Perbarui identitas akun, kata sandi keamanan, atau kelola status akun portal ERP Internal MNC University Anda."
            :badge="$roleMeta['label']"
            :meta="'ID: '.strtoupper($user->username)"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('profile.show') }}"
                    class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Lihat Detail Profil
                </a>
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                >
                    Ke Dashboard
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8">
        <div class="space-y-6 lg:col-span-8 lg:space-y-8">
            <div class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div id="update-password" class="scroll-mt-24 rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <aside aria-label="Ringkasan akun saat ini" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center gap-3.5">
                    <div
                        aria-hidden="true"
                        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border-2 border-primary bg-primary-soft text-lg font-semibold text-primary dark:border-sky-400 dark:bg-slate-800 dark:text-sky-300"
                    >
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-base font-semibold text-ink dark:text-white">{{ $user->name }}</p>
                        <p class="truncate text-xs text-slate-600 dark:text-slate-300">{{ $user->email }}</p>
                    </div>
                </div>

                <p class="mt-4 text-xs leading-relaxed text-ink-secondary dark:text-slate-300">
                    Jika Anda mengganti alamat email, status verifikasi akan diatur ulang hingga email baru dikonfirmasi.
                </p>

                <a
                    href="{{ route('profile.show') }}"
                    class="btn-interactive mt-4 flex min-h-[44px] w-full items-center justify-center rounded-md border border-slate-400 bg-subtle px-4 py-2 text-sm font-medium text-primary hover:border-primary hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-600 dark:bg-slate-800 dark:text-sky-300 dark:hover:border-sky-400 dark:hover:bg-slate-700"
                >
                    Kembali ke Halaman Detail Profil
                </a>
            </aside>

            <div class="rounded-lg border border-rose-300 bg-white p-5 shadow-sm md:p-7 dark:border-rose-900/70 dark:bg-slate-900">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
