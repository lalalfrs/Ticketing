<x-app-layout title="Edit Profil">
    <x-slot name="header">
        <div class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:p-8 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-5 border-b-2 border-primary pb-5 lg:flex-row lg:items-center lg:justify-between lg:pb-6 dark:border-sky-400">
                <div class="space-y-2">
                    <h1 class="text-xl font-semibold tracking-tight text-primary sm:text-2xl lg:text-[28px] lg:leading-tight dark:text-white">
                        Pengaturan &amp; Edit Profil
                    </h1>
                    <p class="max-w-2xl text-sm leading-relaxed text-ink-secondary md:text-base dark:text-slate-300">
                        Perbarui identitas akun, kata sandi keamanan, atau kelola status akun portal ERP Internal MNC University Anda.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('profile.show') }}"
                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                    >
                        <svg aria-hidden="true" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="8" r="4" />
                            <path stroke-linecap="round" d="M4 20c1.8-3.5 5-5 8-5s6.2 1.5 8 5" />
                        </svg>
                        <span>Lihat Detail Profil</span>
                    </a>

                    <a
                        href="{{ route('dashboard') }}"
                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                    >
                        <span>Ke Dashboard</span>
                    </a>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600 md:text-sm dark:text-slate-300">
                <p>
                    Peran aktif: <span class="font-semibold text-primary dark:text-sky-300">{{ $roleMeta['label'] }}</span>
                </p>
                <p>
                    ID Pengguna: <span class="font-medium text-ink dark:text-white">{{ strtoupper($user->username) }}</span>
                </p>
            </div>
        </div>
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
