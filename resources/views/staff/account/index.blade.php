<x-app-layout title="Akun & Password">
    <x-slot name="header">
        <x-page-banner
            title="Akun & Management Password"
            :subtitle="'Kelola kata sandi akun '.$user->name.' ('.$user->username.') agar akses portal tetap aman.'"
            badge="Karyawan / Staff"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('profile.show') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-white/60 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                >
                    Lihat Detail Profil
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <div class="max-w-2xl rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
        @include('profile.partials.update-password-form')
    </div>
</x-app-layout>
