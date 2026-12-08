<x-app-layout title="Akun & Password">
    <x-slot name="header">
        <x-page-banner
            title="Akun & Manajemen Password"
            :subtitle="'Kelola kata sandi akun '.$user->name.' ('.$user->username.') agar akses portal tetap aman.'"
            badge="Karyawan / Staff"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('profile.show') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-ws-md border border-ws-light-border bg-white px-3.5 py-2 text-xs font-medium text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    Lihat Detail Profil
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <div class="max-w-2xl rounded-ws-lg border border-ws-light-border bg-white p-5 md:p-6 dark:border-ws-border dark:bg-ws-surface">
        @include('profile.partials.update-password-form')
    </div>
</x-app-layout>
