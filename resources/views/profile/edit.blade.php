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
                    class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover"
                >
                    Lihat Detail Profil
                </a>
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                >
                    Ke Dashboard
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12">
        <div class="min-w-0 space-y-5 xl:col-span-8">
            <div class="rounded-2xl border border-ws-light-border bg-white p-5 sm:p-6 dark:border-ws-border dark:bg-ws-surface">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div id="update-password" class="scroll-mt-24 rounded-2xl border border-ws-light-border bg-white p-5 sm:p-6 dark:border-ws-border dark:bg-ws-surface">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="min-w-0 space-y-5 xl:col-span-4">
            <aside aria-label="Ringkasan akun saat ini" class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 dark:border-[#243B64] dark:bg-[#121F38]">
                <div class="rounded-xl border border-[#D6E2F5] bg-white p-4 dark:border-[#22365A] dark:bg-[#0B1325]">
                    <div class="flex items-center gap-3.5">
                        <div
                            aria-hidden="true"
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-mnc-navy text-sm font-semibold text-white dark:bg-mnc-blue"
                        >
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->name }}</p>
                            <p class="truncate text-xs text-slate-600 dark:text-slate-400">{{ $user->email }}</p>
                        </div>
                    </div>

                    <p class="mt-3.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                        Jika Anda mengganti alamat email, status verifikasi akan diatur ulang hingga email baru dikonfirmasi.
                    </p>

                    <a
                        href="{{ route('profile.show') }}"
                        class="btn-interactive mt-4 flex min-h-[40px] w-full items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-surface dark:text-sky-300 dark:hover:bg-ws-hover"
                    >
                        Kembali ke Halaman Detail Profil
                    </a>
                </div>
            </aside>

            <div class="rounded-2xl border border-rose-300 bg-white p-5 sm:p-6 dark:border-rose-900/70 dark:bg-ws-surface">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
