<x-app-layout title="Detail Profil">
    <x-slot name="header">
        <x-page-banner
            title="Detail Profil Pengguna"
            subtitle="Data identitas akun, cakupan akses portal, serta daftar sesi perangkat yang terhubung pada ERP Internal MNC University."
            :badge="$roleMeta['label']"
            :meta="'ID: '.strtoupper($user->username)"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover"
                >
                    ← Kembali ke Dashboard
                </a>
                <a
                    href="{{ route('profile.edit') }}"
                    class="btn-interactive inline-flex min-h-[38px] items-center justify-center rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                >
                    Edit Data Profil
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    @if (session('status') === 'verification-link-sent')
        <div
            role="status"
            aria-live="polite"
            class="mb-5 rounded-xl border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
        >
            Tautan verifikasi baru telah dikirim ke alamat email {{ $user->email }}.
        </div>
    @endif

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12">
        {{-- Left Column: Primary Identity Bento Card --}}
        <section
            aria-labelledby="identitas-utama-heading"
            class="flex min-w-0 flex-col justify-between rounded-2xl border border-ws-light-border bg-white p-5 sm:p-6 xl:col-span-4 dark:border-ws-border dark:bg-ws-surface"
        >
            <div>
                <div class="flex items-center gap-4">
                    <div
                        aria-hidden="true"
                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-mnc-navy text-xl font-semibold text-white dark:bg-mnc-blue"
                    >
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>

                    <div class="min-w-0 flex-1 space-y-1">
                        <h2 id="identitas-utama-heading" class="break-words text-lg font-semibold text-slate-900 dark:text-slate-100">
                            {{ $user->name }}
                        </h2>
                        <p class="font-mono text-xs text-slate-600 dark:text-slate-400">
                            ID Pengguna: <span class="font-semibold text-mnc-navy dark:text-sky-300">{{ strtoupper($user->username) }}</span>
                        </p>
                        <span class="inline-flex items-center rounded-full border border-ws-light-border bg-ws-light-canvas px-2.5 py-0.5 text-[11px] font-semibold text-mnc-navy dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300">
                            {{ $roleMeta['label'] }}
                        </span>
                    </div>
                </div>

                <div class="mt-5 border-t border-ws-light-border pt-4 dark:border-ws-border">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Cakupan Akses Modul
                    </h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-700 dark:text-slate-300">
                        {{ $roleMeta['scope'] }}
                    </p>
                </div>

                <div class="mt-5 border-t border-ws-light-border pt-4 dark:border-ws-border">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Status Verifikasi Email
                    </h3>

                    @if ($user->email_verified_at)
                        <div class="mt-2 flex items-start gap-2.5 rounded-xl border border-emerald-600/40 bg-emerald-50 p-3 text-emerald-900 dark:border-emerald-500/50 dark:bg-emerald-950/50 dark:text-emerald-200">
                            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                            </svg>
                            <div class="min-w-0 text-xs leading-relaxed">
                                <p class="font-semibold">Alamat email terverifikasi</p>
                                <p class="mt-0.5 font-mono text-[11px] tabular-nums">
                                    Diverifikasi pada {{ $user->email_verified_at->locale('id')->translatedFormat('d F Y, H:i') }}
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="mt-2 space-y-3 rounded-xl border border-amber-600/50 bg-amber-50 p-3 text-amber-900 dark:border-amber-500/50 dark:bg-amber-950/50 dark:text-amber-200">
                            <p class="text-xs font-semibold">
                                Alamat email belum terverifikasi.
                            </p>
                            <form method="POST" action="{{ route('verification.send') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="btn-interactive inline-flex min-h-[40px] w-full items-center justify-center rounded-xl bg-amber-500 px-3 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400"
                                >
                                    Kirim Ulang Email Verifikasi
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-5 space-y-2.5 border-t border-ws-light-border pt-4 dark:border-ws-border">
                <a
                    href="{{ route('profile.edit') }}"
                    class="btn-interactive flex min-h-[42px] w-full items-center justify-between rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2 text-xs font-semibold text-mnc-navy hover:border-mnc-blue hover:bg-ws-light-hover dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:border-sky-400 dark:hover:bg-ws-hover"
                >
                    <span>Perbarui Informasi Profil</span>
                    <span aria-hidden="true">→</span>
                </a>

                <a
                    href="{{ route('profile.edit') }}#update-password"
                    class="btn-interactive flex min-h-[42px] w-full items-center justify-between rounded-xl border border-ws-light-border bg-ws-light-canvas px-4 py-2 text-xs font-semibold text-slate-800 hover:border-mnc-blue hover:bg-ws-light-hover hover:text-mnc-navy dark:border-ws-border dark:bg-ws-canvas dark:text-slate-200 dark:hover:border-sky-400 dark:hover:bg-ws-hover"
                >
                    <span>Ubah Kata Sandi Akun</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </section>

        {{-- Right Column: Contrasting Framed Profile Metadata + Active Sessions --}}
        <div class="min-w-0 space-y-5 xl:col-span-8">
            <section
                aria-labelledby="data-profil-heading"
                class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
            >
                <h2 id="data-profil-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                    Rincian Data Profil
                </h2>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                    Data akun resmi yang tersimpan pada basis data sistem saat ini.
                </p>

                <dl class="mt-4 grid grid-cols-1 gap-3.5 md:grid-cols-2">
                    <div class="rounded-xl border border-[#D6E2F5] bg-white p-4 dark:border-[#22365A] dark:bg-[#0B1325]">
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Nama Lengkap</dt>
                        <dd class="mt-1 break-words text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $user->name }}</dd>
                    </div>

                    <div class="rounded-xl border border-[#D6E2F5] bg-white p-4 dark:border-[#22365A] dark:bg-[#0B1325]">
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Username Login</dt>
                        <dd class="mt-1 break-words font-mono text-sm font-semibold text-mnc-navy dark:text-sky-300">{{ $user->username }}</dd>
                    </div>

                    <div class="rounded-xl border border-[#D6E2F5] bg-white p-4 dark:border-[#22365A] dark:bg-[#0B1325]">
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Nomor Registrasi Sistem</dt>
                        <dd class="mt-1 font-mono text-sm font-semibold text-slate-900 dark:text-slate-100">ID-{{ strtoupper($user->username) }} · #{{ str_pad((string) $user->id, 4, '0', STR_PAD_LEFT) }}</dd>
                    </div>

                    <div class="rounded-xl border border-[#D6E2F5] bg-white p-4 dark:border-[#22365A] dark:bg-[#0B1325]">
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Alamat Email Terdaftar</dt>
                        <dd class="mt-1 break-all text-sm font-semibold text-slate-900 sm:break-words dark:text-slate-100">{{ $user->email }}</dd>
                    </div>

                    <div class="rounded-xl border border-[#D6E2F5] bg-white p-4 dark:border-[#22365A] dark:bg-[#0B1325]">
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Peran di Portal ERP</dt>
                        <dd class="mt-1 text-sm font-semibold text-mnc-navy dark:text-sky-300">{{ $roleMeta['label'] }}</dd>
                    </div>

                    <div class="rounded-xl border border-[#D6E2F5] bg-white p-4 dark:border-[#22365A] dark:bg-[#0B1325]">
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Status Akun</dt>
                        <dd class="mt-1 text-sm font-semibold text-emerald-800 dark:text-emerald-300">
                            Aktif ({{ $user->email_verified_at ? 'Email Terverifikasi' : 'Belum Verifikasi Email' }})
                        </dd>
                    </div>

                    <div class="rounded-xl border border-[#D6E2F5] bg-white p-4 dark:border-[#22365A] dark:bg-[#0B1325]">
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Tanggal Akun Dibuat</dt>
                        <dd class="mt-1 font-mono text-xs font-medium tabular-nums text-slate-900 dark:text-slate-100">
                            {{ $user->created_at ? $user->created_at->locale('id')->translatedFormat('d F Y, H:i') : 'Tidak tercatat' }}
                        </dd>
                    </div>

                    <div class="rounded-xl border border-[#D6E2F5] bg-white p-4 dark:border-[#22365A] dark:bg-[#0B1325]">
                        <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Pembaruan Profil Terakhir</dt>
                        <dd class="mt-1 font-mono text-xs font-medium tabular-nums text-slate-900 dark:text-slate-100">
                            @if ($user->updated_at)
                                {{ $user->updated_at->locale('id')->translatedFormat('d F Y, H:i') }}
                                <span class="mt-0.5 block font-sans text-[11px] font-normal text-slate-500 dark:text-slate-400">
                                    ({{ $user->updated_at->locale('id')->diffForHumans() }})
                                </span>
                            @else
                                Tidak tercatat
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>

            {{-- Active Device Sessions Bento Card --}}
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
                class="rounded-2xl border border-ws-light-border bg-white p-5 sm:p-6 dark:border-ws-border dark:bg-ws-surface"
            >
                <div class="flex flex-col gap-3 border-b border-ws-light-border pb-4 sm:flex-row sm:items-center sm:justify-between dark:border-ws-border">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 id="sesi-aktif-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                                Sesi Perangkat Aktif
                            </h2>
                            <span class="rounded-full bg-ws-light-canvas px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-ws-canvas dark:text-sky-300" x-text="sessions.length">
                                {{ count($sessions) }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                            Daftar peramban yang sedang masuk menggunakan akun Anda.
                        </p>
                    </div>

                    <button
                        type="button"
                        x-on:click="refreshSessions()"
                        x-bind:disabled="loading"
                        class="btn-interactive inline-flex min-h-[38px] items-center justify-center gap-2 rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover disabled:opacity-60 dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover"
                    >
                        <svg aria-hidden="true" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span x-text="loading ? 'Memuat...' : 'Muat Ulang'">Muat Ulang</span>
                    </button>
                </div>

                <div
                    x-show="loading"
                    x-cloak
                    role="status"
                    aria-live="polite"
                    class="mt-4 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-6 text-center dark:border-ws-border dark:bg-ws-canvas/60"
                >
                    <p class="text-xs font-medium text-slate-600 dark:text-slate-300">
                        Memuat daftar sesi perangkat aktif Anda...
                    </p>
                </div>

                <div
                    x-show="!loading && errorMessage"
                    x-cloak
                    role="alert"
                    class="mt-4 rounded-xl border border-rose-600/60 bg-rose-50 p-5 text-center dark:border-rose-500/60 dark:bg-rose-950/50"
                >
                    <p class="text-sm font-semibold text-rose-900 dark:text-rose-200" x-text="errorMessage">
                        Gagal memuat daftar sesi perangkat aktif.
                    </p>
                    <button
                        type="button"
                        x-on:click="refreshSessions()"
                        class="btn-interactive mt-3 inline-flex min-h-[38px] items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-800 dark:bg-rose-500 dark:text-slate-950"
                    >
                        Coba Muat Ulang
                    </button>
                </div>

                <div
                    x-show="!loading && !errorMessage && sessions.length === 0"
                    x-cloak
                    class="mt-4 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-6 text-center dark:border-ws-border dark:bg-ws-canvas/60"
                >
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Belum ada catatan sesi perangkat tersimpan di basis data.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Sesi masuk Anda saat ini tetap aktif pada peramban ini. Klik Muat Ulang untuk memeriksa kembali catatan sesi terbaru.
                    </p>
                </div>

                <ul
                    x-show="!loading && !errorMessage && sessions.length > 0"
                    class="mt-4 space-y-3"
                >
                    <template x-for="(item, index) in sessions" :key="index">
                        <li class="flex flex-col gap-3 rounded-xl border border-ws-light-border bg-ws-light-canvas/60 p-4 sm:flex-row sm:items-center sm:justify-between dark:border-ws-border dark:bg-ws-canvas/60">
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-mnc-navy/10 text-mnc-navy dark:bg-sky-400/15 dark:text-sky-300">
                                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="2" y="3" width="20" height="14" rx="2" />
                                        <path stroke-linecap="round" d="M8 21h8M12 17v4" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100" x-text="item.device"></p>
                                    <p class="mt-0.5 font-mono text-xs text-slate-600 dark:text-slate-400">
                                        Alamat IP: <span class="font-medium" x-text="item.ip_address"></span> · Aktivitas: <span x-text="item.last_active"></span>
                                    </p>
                                </div>
                            </div>

                            <span
                                x-show="item.is_current"
                                class="inline-flex self-start rounded-full border border-emerald-600/40 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-900 sm:self-center dark:border-emerald-500/50 dark:bg-emerald-950/60 dark:text-emerald-200"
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
