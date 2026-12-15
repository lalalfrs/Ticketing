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
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    Lihat Detail Profil
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12">
        <aside class="min-w-0 rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 xl:col-span-5 dark:border-[#243B64] dark:bg-[#121F38]">
            <div class="rounded-xl border border-[#D6E2F5] bg-white p-5 dark:border-[#22365A] dark:bg-[#0B1325]">
                <div class="flex items-center gap-3.5">
                    <span
                        aria-hidden="true"
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-mnc-navy text-sm font-semibold text-white dark:bg-mnc-blue"
                    >
                        {{ strtoupper(substr($user->name ?? 'US', 0, 2)) }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-base font-semibold text-slate-900 dark:text-slate-100">{{ $user->name }}</p>
                        <p class="truncate font-mono text-xs text-mnc-navy dark:text-sky-300">ID: {{ strtoupper($user->username) }}</p>
                    </div>
                </div>

                <dl class="mt-4 space-y-2.5 border-t border-ws-light-border pt-4 text-xs dark:border-ws-border">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-slate-500 dark:text-slate-400">Peran</dt>
                        <dd class="font-semibold text-slate-900 dark:text-slate-100">{{ $user->roleLabel() }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-slate-500 dark:text-slate-400">Email</dt>
                        <dd class="truncate font-medium text-slate-900 dark:text-slate-100">{{ $user->email }}</dd>
                    </div>
                </dl>
            </div>
        </aside>

        <section class="min-w-0 rounded-2xl border border-ws-light-border bg-white p-5 sm:p-6 xl:col-span-7 dark:border-ws-border dark:bg-ws-surface">
            @include('profile.partials.update-password-form')
        </section>
    </div>
</x-app-layout>
