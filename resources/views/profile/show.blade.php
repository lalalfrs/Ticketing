<x-app-layout title="Detail Profil">
    <x-slot name="header">
        <div class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:p-8 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-5 border-b-2 border-primary pb-5 lg:flex-row lg:items-center lg:justify-between lg:pb-6 dark:border-sky-400">
                <div class="space-y-2">
                    <h1 class="text-xl font-semibold tracking-tight text-primary sm:text-2xl lg:text-[28px] lg:leading-tight dark:text-white">
                        Detail Profil Pengguna
                    </h1>
                    <p class="max-w-2xl text-sm leading-relaxed text-ink-secondary md:text-base dark:text-slate-300">
                        Data identitas akun, cakupan akses portal, serta daftar sesi perangkat yang terhubung pada ERP Internal MNC University.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('dashboard') }}"
                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                    >
                        <svg aria-hidden="true" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Kembali ke Dashboard</span>
                    </a>

                    <a
                        href="{{ route('profile.edit') }}"
                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300 dark:focus-visible:ring-sky-300 dark:focus-visible:ring-offset-slate-900"
                    >
                        <svg aria-hidden="true" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Edit Data Profil</span>
                    </a>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600 md:text-sm dark:text-slate-300">
                <p>
                    Akun aktif: <span class="font-semibold text-primary dark:text-sky-300">{{ $user->name }}</span> (ID: {{ strtoupper($user->username) }})
                </p>
                <p>
                    Periode Akademik Aktif: <span class="font-medium text-ink dark:text-white">2026/2027 · Semester Ganjil</span>
                </p>
            </div>
        </div>
    </x-slot>

    @if (session('status') === 'verification-link-sent')
        <div
            role="status"
            aria-live="polite"
            class="mb-6 rounded-md border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
        >
            Tautan verifikasi baru telah dikirim ke alamat email {{ $user->email }}.
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8">
        {{-- Left Focal Point: Primary Identity Summary Card --}}
        <section
            aria-labelledby="identitas-utama-heading"
            class="flex flex-col justify-between rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:col-span-4 dark:border-slate-800 dark:bg-slate-900"
        >
            <div>
                <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-center lg:flex-col lg:items-start">
                    {{-- Initial-based placeholder avatar per R-23 (no assumed profile photo) --}}
                    <div
                        aria-hidden="true"
                        class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full border-2 border-primary bg-primary-soft text-2xl font-semibold text-primary dark:border-sky-400 dark:bg-slate-800 dark:text-sky-300"
                    >
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>

                    <div class="min-w-0 flex-1 space-y-1.5">
                        <h2 id="identitas-utama-heading" class="break-words text-xl font-semibold text-ink lg:text-2xl dark:text-white">
                            {{ $user->name }}
                        </h2>
                        <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                            ID Pengguna: <span class="font-semibold text-primary dark:text-sky-300">{{ strtoupper($user->username) }}</span>
                        </p>
                        <span class="inline-flex items-center rounded-sm bg-primary px-2.5 py-1 text-xs font-semibold text-white dark:bg-sky-400 dark:text-slate-950">
                            {{ $roleMeta['label'] }}
                        </span>
                    </div>
                </div>

                <div class="mt-6 border-t border-line pt-5 dark:border-slate-800">
                    <h3 class="text-xs font-semibold uppercase tracking-normal text-slate-600 dark:text-slate-300">
                        Cakupan Akses Modul
                    </h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-ink-secondary dark:text-slate-300">
                        {{ $roleMeta['scope'] }}
                    </p>
                </div>

                <div class="mt-5 border-t border-line pt-5 dark:border-slate-800">
                    <h3 class="text-xs font-semibold uppercase tracking-normal text-slate-600 dark:text-slate-300">
                        Status Verifikasi Email
                    </h3>

                    @if ($user->email_verified_at)
                        <div class="mt-2 flex items-start gap-2.5 rounded-sm border border-emerald-600/50 bg-emerald-50 p-3 text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/50 dark:text-emerald-200">
                            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                            </svg>
                            <div class="min-w-0 text-xs leading-relaxed">
                                <p class="font-semibold">Alamat email terverifikasi</p>
                                <p class="mt-0.5">
                                    Diverifikasi pada {{ $user->email_verified_at->locale('id')->translatedFormat('d F Y, H:i') }}
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="mt-2 space-y-3 rounded-sm border border-amber-600/60 bg-amber-50 p-3 text-amber-900 dark:border-amber-500/60 dark:bg-amber-950/50 dark:text-amber-200">
                            <p class="text-xs font-semibold">
                                Alamat email belum terverifikasi.
                            </p>
                            <form method="POST" action="{{ route('verification.send') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="btn-interactive inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-amber-800 px-3 py-2 text-xs font-semibold text-white hover:bg-amber-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-800 dark:bg-amber-400 dark:text-slate-950 dark:hover:bg-amber-300"
                                >
                                    Kirim Ulang Email Verifikasi
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-6 space-y-2.5 border-t border-line pt-5 dark:border-slate-800">
                <a
                    href="{{ route('profile.edit') }}"
                    class="btn-interactive flex min-h-[44px] w-full items-center justify-between rounded-md border border-slate-400 bg-subtle px-4 py-2.5 text-sm font-medium text-primary hover:border-primary hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-600 dark:bg-slate-800 dark:text-sky-300 dark:hover:border-sky-400 dark:hover:bg-slate-700"
                >
                    <span>Perbarui Informasi Profil</span>
                    <svg aria-hidden="true" class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                    </svg>
                </a>

                <a
                    href="{{ route('profile.edit') }}#update-password"
                    class="btn-interactive flex min-h-[44px] w-full items-center justify-between rounded-md border border-slate-400 bg-subtle px-4 py-2.5 text-sm font-medium text-ink hover:border-primary hover:bg-primary-soft hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-sky-400 dark:hover:bg-slate-700"
                >
                    <span>Ubah Kata Sandi Akun</span>
                    <svg aria-hidden="true" class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </section>

        {{-- Right Column: Detailed Account Data + Active Device Sessions --}}
        <div class="space-y-6 lg:col-span-8 lg:space-y-8">
            {{-- Structured Profile Metadata Definition List --}}
            <section
                aria-labelledby="data-profil-heading"
                class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="border-b border-line pb-4 dark:border-slate-800">
                    <h2 id="data-profil-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                        Rincian Data Profil
                    </h2>
                    <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                        Data akun resmi yang tersimpan pada basis data sistem saat ini.
                    </p>
                </div>

                <dl class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-5">
                    <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                        <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">
                            Nama Lengkap
                        </dt>
                        <dd class="mt-1 break-words text-base font-semibold text-ink dark:text-white">
                            {{ $user->name }}
                        </dd>
                    </div>

                    <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                        <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">
                            Username Login
                        </dt>
                        <dd class="mt-1 break-words text-base font-semibold text-ink dark:text-white">
                            {{ $user->username }}
                        </dd>
                    </div>

                    <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                        <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">
                            Nomor Registrasi Sistem
                        </dt>
                        <dd class="mt-1 text-base font-semibold text-ink dark:text-white">
                            ID-{{ strtoupper($user->username) }} · #{{ str_pad((string) $user->id, 4, '0', STR_PAD_LEFT) }}
                        </dd>
                    </div>

                    <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                        <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">
                            Alamat Email Terdaftar
                        </dt>
                        <dd class="mt-1 break-all text-base font-semibold text-ink sm:break-words dark:text-white">
                            {{ $user->email }}
                        </dd>
                    </div>

                    <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                        <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">
                            Peran di Portal ERP
                        </dt>
                        <dd class="mt-1 text-base font-semibold text-primary dark:text-sky-300">
                            {{ $roleMeta['label'] }}
                        </dd>
                    </div>

                    <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                        <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">
                            Status Akun
                        </dt>
                        <dd class="mt-1 text-base font-semibold text-emerald-800 dark:text-emerald-300">
                            Aktif ({{ $user->email_verified_at ? 'Email Terverifikasi' : 'Belum Verifikasi Email' }})
                        </dd>
                    </div>

                    <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                        <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">
                            Tanggal Akun Dibuat
                        </dt>
                        <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                            {{ $user->created_at ? $user->created_at->locale('id')->translatedFormat('d F Y, H:i') : 'Tidak tercatat' }}
                        </dd>
                    </div>

                    <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                        <dt class="text-xs font-medium text-slate-600 dark:text-slate-300">
                            Pembaruan Profil Terakhir
                        </dt>
                        <dd class="mt-1 text-sm font-medium text-ink md:text-base dark:text-white">
                            @if ($user->updated_at)
                                {{ $user->updated_at->locale('id')->translatedFormat('d F Y, H:i') }}
                                <span class="block text-xs font-normal text-slate-600 dark:text-slate-300">
                                    ({{ $user->updated_at->locale('id')->diffForHumans() }})
                                </span>
                            @else
                                Tidak tercatat
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>

            {{-- Active Device Sessions Panel with Empty, Loading, Populated, and Error States (R-27) --}}
            <section
                aria-labelledby="sesi-aktif-heading"
                x-data="{
                    sessions: @js($sessions),
                    errorMessage: @js($sessionError),
                    loading: false,
                    async refreshSessions() {
                        this.loading = true;
                        this.errorMessage = null;
                        try {
                            const response = await fetch('{{ route('profile.sessions') }}', {
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                            });
                            if (!response.ok) {
                                throw new Error('Permintaan gagal');
                            }
                            const payload = await response.json();
                            this.sessions = Array.isArray(payload.sessions) ? payload.sessions : [];
                        } catch (e) {
                            this.errorMessage = 'Gagal memuat daftar sesi perangkat aktif. Periksa koneksi jaringan lalu coba muat ulang.';
                        } finally {
                            this.loading = false;
                        }
                    }
                }"
                class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="flex flex-col gap-4 border-b border-line pb-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">
                    <div>
                        <h2 id="sesi-aktif-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            Sesi Perangkat Aktif
                        </h2>
                        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                            Daftar peramban yang sedang masuk menggunakan akun Anda.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-11 min-w-[68px] flex-col items-center justify-center rounded-sm border border-[#E0F2FE] bg-[#F0F9FF] px-3 text-[#0369A1] dark:border-sky-700 dark:bg-sky-950 dark:text-sky-200">
                            <span class="text-[11px] leading-none">Sesi</span>
                            <span class="mt-0.5 text-sm font-semibold leading-none" x-text="sessions.length">{{ count($sessions) }}</span>
                        </div>

                        <button
                            type="button"
                            x-on:click="refreshSessions()"
                            x-bind:disabled="loading"
                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md border border-slate-500 bg-white px-3.5 py-2 text-xs font-semibold text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary disabled:opacity-60 md:text-sm dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                        >
                            <svg aria-hidden="true" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span x-text="loading ? 'Memuat...' : 'Muat Ulang'">Muat Ulang</span>
                        </button>
                    </div>
                </div>

                {{-- Loading State --}}
                <div
                    x-show="loading"
                    x-cloak
                    role="status"
                    aria-live="polite"
                    class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60"
                >
                    <div class="mx-auto max-w-md space-y-3">
                        <div class="mx-auto h-4 w-2/3 animate-pulse rounded-sm bg-slate-300 motion-reduce:animate-none dark:bg-slate-700"></div>
                        <div class="mx-auto h-3 w-1/2 animate-pulse rounded-sm bg-slate-300 motion-reduce:animate-none dark:bg-slate-700"></div>
                        <p class="text-xs font-medium text-ink-secondary dark:text-slate-300">
                            Memuat daftar sesi perangkat aktif Anda...
                        </p>
                    </div>
                </div>

                {{-- Error State --}}
                <div
                    x-show="!loading && errorMessage"
                    x-cloak
                    role="alert"
                    class="mt-5 rounded-md border border-rose-600/60 bg-rose-50 p-5 text-center dark:border-rose-500/60 dark:bg-rose-950/50"
                >
                    <p class="text-sm font-semibold text-rose-900 dark:text-rose-200" x-text="errorMessage">
                        Gagal memuat daftar sesi perangkat aktif.
                    </p>
                    <button
                        type="button"
                        x-on:click="refreshSessions()"
                        class="btn-interactive mt-3 inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-800 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-800 dark:bg-rose-400 dark:text-slate-950"
                    >
                        Coba Muat Ulang
                    </button>
                </div>

                {{-- Empty State --}}
                <div
                    x-show="!loading && !errorMessage && sessions.length === 0"
                    x-cloak
                    class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60"
                >
                    <p class="text-sm font-medium text-ink dark:text-slate-100">
                        Belum ada catatan sesi perangkat tersimpan di basis data.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                        Sesi masuk Anda saat ini tetap aktif pada peramban ini. Klik Muat Ulang untuk memeriksa kembali catatan sesi terbaru.
                    </p>
                </div>

                {{-- Populated State --}}
                <ul
                    x-show="!loading && !errorMessage && sessions.length > 0"
                    class="mt-5 space-y-3"
                >
                    <template x-for="(item, index) in sessions" :key="index">
                        <li class="flex flex-col gap-3 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                            <div class="flex items-start gap-3.5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-sm bg-primary-soft text-primary dark:bg-slate-700 dark:text-sky-300">
                                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="2" y="3" width="20" height="14" rx="2" />
                                        <path stroke-linecap="round" d="M8 21h8M12 17v4" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-ink dark:text-white" x-text="item.device"></p>
                                    <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">
                                        Alamat IP: <span class="font-medium" x-text="item.ip_address"></span> · Aktivitas: <span x-text="item.last_active"></span>
                                    </p>
                                </div>
                            </div>

                            <span
                                x-show="item.is_current"
                                class="inline-flex self-start rounded-sm border border-emerald-600/50 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-900 sm:self-center dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200"
                            >
                                Perangkat Ini
                            </span>
                        </li>
                    </template>
                </ul>
            </section>
        </div>
    </div>
</x-app-layout>
