@php
    $currentUser = Auth::user();
    $isAdmin = $currentUser->isAdmin();
    $isStaff = $currentUser->isStaff();
    $isHeadOfIt = $currentUser->isHeadOfIt();
    $roleLabel = $currentUser->roleLabel();
    $roleWelcomeNote = match (true) {
        $isAdmin => 'Pantau progres tiket, lihat aktivitas login dan logout user, kelola history ticket, kirim notifikasi tindak lanjut, dan atur akun pengguna dari satu tempat.',
        $isStaff => 'Ajukan tiket layanan, pilih layanan dari service katalog, pantau history tiket pribadi, baca notifikasi, dan kelola kata sandi akun Anda.',
        $isHeadOfIt => 'Kelola persetujuan tiket masuk dan pantau status pengerjaan seluruh tugas yang sudah disetujui Pak Dewan.',
        default => 'Berikut ringkasan jadwal, presensi, dan akses cepat modul akademik Anda untuk semester aktif.',
    };
@endphp

<x-app-layout title="Dashboard">
    @if ($isAdmin)
        <x-slot name="header">
            <x-page-banner
                :title="'Selamat Datang, '.$currentUser->name.'!'"
                :subtitle="$roleWelcomeNote"
                :badge="$roleLabel"
                :meta="'ID: '.strtoupper($currentUser->username)"
            />
        </x-slot>

        <div class="space-y-8 lg:space-y-10">
            {{-- 4 Real Metric Cards with colored icons, count-up numbers, and thick status accent bars --}}
            <section aria-label="Ringkasan Fitur Ticketing Admin" class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4 xl:gap-5">
                <a
                    href="{{ route('admin.tickets.tracking') }}"
                    style="--stagger: 0"
                    class="reveal-item card-interactive group flex flex-col justify-between overflow-hidden rounded-lg border border-amber-300 bg-white p-5 shadow-sm hover:border-amber-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-amber-700/60 dark:bg-slate-900 dark:hover:border-amber-400"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold text-amber-900 lg:text-sm dark:text-amber-300">Tiket In Progress</p>
                            <p
                                x-data="countUp({{ $adminStats['in_progress_tickets'] ?? 0 }})"
                                x-text="display"
                                class="mt-2 text-3xl font-semibold leading-none text-ink lg:text-4xl dark:text-white"
                            >{{ $adminStats['in_progress_tickets'] ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">Masih dalam pengerjaan</p>
                        </div>
                        <span class="icon-badge-animated flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-amber-100 text-amber-800 dark:bg-amber-950/80 dark:text-amber-300">
                            <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v3a2 2 0 100 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 100-4V7z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-5 border-t border-line pt-3 dark:border-slate-800">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-ink dark:text-slate-200">Tiket Tracking</span>
                            <span class="font-semibold text-amber-800 group-hover:underline dark:text-amber-300">Buka &rsaquo;</span>
                        </div>
                        <div class="progress-bar-animated mt-3 h-1.5 w-full rounded-full bg-gradient-to-r from-amber-500 to-amber-400"></div>
                    </div>
                </a>

                <a
                    href="{{ route('admin.tickets.history') }}"
                    style="--stagger: 1"
                    class="reveal-item card-interactive group flex flex-col justify-between overflow-hidden rounded-lg border border-emerald-300 bg-white p-5 shadow-sm hover:border-emerald-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-emerald-700/60 dark:bg-slate-900 dark:hover:border-emerald-400"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold text-emerald-900 lg:text-sm dark:text-emerald-300">Tiket Selesai</p>
                            <p
                                x-data="countUp({{ $adminStats['completed_tickets'] ?? 0 }})"
                                x-text="display"
                                class="mt-2 text-3xl font-semibold leading-none text-ink lg:text-4xl dark:text-white"
                            >{{ $adminStats['completed_tickets'] ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">Tersimpan di history</p>
                        </div>
                        <span class="icon-badge-animated flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300">
                            <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-5 border-t border-line pt-3 dark:border-slate-800">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-ink dark:text-slate-200">History Ticket</span>
                            <span class="font-semibold text-emerald-800 group-hover:underline dark:text-emerald-300">Buka &rsaquo;</span>
                        </div>
                        <div class="progress-bar-animated mt-3 h-1.5 w-full rounded-full bg-gradient-to-r from-emerald-600 to-teal-400"></div>
                    </div>
                </a>

                <a
                    href="{{ route('admin.notifications.index') }}"
                    style="--stagger: 2"
                    class="reveal-item card-interactive group flex flex-col justify-between overflow-hidden rounded-lg border border-sky-300 bg-white p-5 shadow-sm hover:border-sky-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-sky-700/60 dark:bg-slate-900 dark:hover:border-sky-400"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold text-sky-900 lg:text-sm dark:text-sky-300">Total Notifikasi</p>
                            <p
                                x-data="countUp({{ $adminStats['total_notifications'] ?? 0 }})"
                                x-text="display"
                                class="mt-2 text-3xl font-semibold leading-none text-ink lg:text-4xl dark:text-white"
                            >{{ $adminStats['total_notifications'] ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">Push notifikasi terkirim</p>
                        </div>
                        <span class="icon-badge-animated flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-sky-100 text-sky-800 dark:bg-sky-950/80 dark:text-sky-300">
                            <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-5 border-t border-line pt-3 dark:border-slate-800">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-ink dark:text-slate-200">Manajemen Notifikasi</span>
                            <span class="font-semibold text-sky-800 group-hover:underline dark:text-sky-300">Buka &rsaquo;</span>
                        </div>
                        <div class="progress-bar-animated mt-3 h-1.5 w-full rounded-full bg-gradient-to-r from-[#0F2A6B] to-sky-500"></div>
                    </div>
                </a>

                <a
                    href="{{ route('admin.users.index') }}"
                    style="--stagger: 3"
                    class="reveal-item card-interactive group flex flex-col justify-between overflow-hidden rounded-lg border border-indigo-300 bg-white p-5 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-indigo-700/60 dark:bg-slate-900 dark:hover:border-sky-400"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold text-primary lg:text-sm dark:text-indigo-300">Total Pengguna</p>
                            <p
                                x-data="countUp({{ $adminStats['total_users'] ?? 0 }})"
                                x-text="display"
                                class="mt-2 text-3xl font-semibold leading-none text-ink lg:text-4xl dark:text-white"
                            >{{ $adminStats['total_users'] ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">Akun aktif terdaftar</p>
                        </div>
                        <span class="icon-badge-animated flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-indigo-100 text-primary dark:bg-indigo-950/80 dark:text-indigo-300">
                            <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-5 border-t border-line pt-3 dark:border-slate-800">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-ink dark:text-slate-200">Manajemen Pengguna</span>
                            <span class="font-semibold text-primary group-hover:underline dark:text-sky-300">Buka &rsaquo;</span>
                        </div>
                        <div class="progress-bar-animated mt-3 h-1.5 w-full rounded-full bg-gradient-to-r from-[#0F2A6B] to-amber-400"></div>
                    </div>
                </a>
            </section>

            {{-- Tiket Tracking Terbaru --}}
            <section aria-labelledby="progres-terbaru-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-3 border-b border-line pb-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">
                    <div>
                        <h2 id="progres-terbaru-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            Progres Tiket Terbaru
                        </h2>
                        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                            Ringkasan tiket terbaru dari fitur Tiket Tracking.
                        </p>
                    </div>
                    <a
                        href="{{ route('admin.tickets.tracking') }}"
                        class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                    >
                        Kelola Tiket Tracking
                    </a>
                </div>

                @if (($recentTickets ?? collect())->isEmpty())
                    <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                        <p class="text-sm font-medium text-ink dark:text-slate-100">
                            Belum ada tiket yang tercatat saat ini.
                        </p>
                    </div>
                @else
                    <div class="mt-5 space-y-3">
                        @foreach ($recentTickets as $ticket)
                            <div class="flex flex-col gap-3 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-semibold text-primary dark:text-sky-300">{{ $ticket->ticket_code }}</span>
                                        <span class="rounded-sm px-2 py-0.5 text-xs font-semibold {{ $ticket->isCompleted() ? 'border border-emerald-600/50 bg-emerald-50 text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200' : 'border border-amber-600/50 bg-amber-50 text-amber-900 dark:border-amber-500/60 dark:bg-amber-950/60 dark:text-amber-200' }}">
                                            {{ $ticket->isCompleted() ? 'Selesai' : 'In Progress' }}
                                        </span>
                                    </div>
                                    <p class="mt-1 truncate text-sm font-semibold text-ink dark:text-white">{{ $ticket->title }}</p>
                                    @if ($ticket->progress_note)
                                        <p class="mt-0.5 truncate text-xs text-slate-600 dark:text-slate-300">{{ $ticket->progress_note }}</p>
                                    @endif
                                </div>

                                <a
                                    href="{{ $ticket->isCompleted() ? route('admin.tickets.show', $ticket) : route('admin.tickets.tracking') }}"
                                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-slate-500 bg-white px-3.5 py-2 text-xs font-semibold text-ink hover:bg-subtle dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-700"
                                >
                                    {{ $ticket->isCompleted() ? 'Lihat Detail' : 'Update Progress' }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- 2 Side-by-Side Panels: Activity Logs + Manajemen Notifikasi --}}
            <section aria-label="Ringkasan Aktivitas dan Notifikasi" class="grid grid-cols-1 gap-6 lg:grid-cols-2 lg:gap-8">
                <div class="flex flex-col justify-between rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
                    <div>
                        <div class="flex items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
                            <h2 class="text-lg font-semibold text-ink dark:text-white">Aktivitas Login &amp; Logout Terbaru</h2>
                            <a
                                href="{{ route('admin.activity-logs.index') }}"
                                class="text-xs font-semibold text-primary hover:underline dark:text-sky-300"
                            >
                                Lihat Semua
                            </a>
                        </div>

                        @if (($recentLogs ?? collect())->isEmpty())
                            <p class="mt-5 rounded-md border border-line bg-subtle p-5 text-center text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-300">
                                Belum ada catatan aktivitas login atau logout user.
                            </p>
                        @else
                            <ul class="mt-4 divide-y divide-line dark:divide-slate-800">
                                @foreach ($recentLogs as $log)
                                    <li class="flex items-center justify-between gap-3 py-3">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-medium text-ink dark:text-white">{{ $log->user?->name ?? 'Pengguna Terhapus' }}</p>
                                            <p class="text-xs text-slate-600 dark:text-slate-300">{{ $log->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}</p>
                                        </div>
                                        <span class="shrink-0 rounded-sm border px-2 py-0.5 text-xs font-semibold {{ $log->action === \App\Models\ActivityLog::ACTION_LOGIN ? 'border-emerald-600/50 bg-emerald-50 text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200' : 'border-slate-400 bg-slate-100 text-slate-800 dark:border-slate-500 dark:bg-slate-700 dark:text-slate-100' }}">
                                            {{ $log->action === \App\Models\ActivityLog::ACTION_LOGIN ? 'Login' : 'Logout' }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col justify-between rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
                    <div>
                        <div class="flex items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
                            <h2 class="text-lg font-semibold text-ink dark:text-white">Notifikasi Terbaru</h2>
                            <a
                                href="{{ route('admin.notifications.index') }}"
                                class="text-xs font-semibold text-primary hover:underline dark:text-sky-300"
                            >
                                Kelola Notifikasi
                            </a>
                        </div>

                        @if (($recentNotifications ?? collect())->isEmpty())
                            <p class="mt-5 rounded-md border border-line bg-subtle p-5 text-center text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-300">
                                Belum ada notifikasi yang dikirimkan.
                            </p>
                        @else
                            <ul class="mt-4 divide-y divide-line dark:divide-slate-800">
                                @foreach ($recentNotifications as $notification)
                                    <li class="py-3">
                                        <p class="text-xs font-semibold text-primary dark:text-sky-300">
                                            {{ $notification->ticket?->ticket_code ?? 'Projek Terhapus' }}
                                        </p>
                                        <p class="mt-0.5 line-clamp-2 text-sm text-ink dark:text-white">{{ $notification->message }}</p>
                                        <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">{{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </section>

            {{-- Akses Cepat 5 Fitur Admin --}}
            <section aria-label="Akses Cepat Fitur Admin" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <a href="{{ route('admin.tickets.tracking') }}" class="card-interactive flex min-h-[88px] flex-col justify-center rounded-md border border-line bg-white p-4 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-400">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Tiket Tracking</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Pantau &amp; update progres</span>
                </a>
                <a href="{{ route('admin.activity-logs.index') }}" class="card-interactive flex min-h-[88px] flex-col justify-center rounded-md border border-line bg-white p-4 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-400">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Activity Logs</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Log login &amp; logout user</span>
                </a>
                <a href="{{ route('admin.tickets.history') }}" class="card-interactive flex min-h-[88px] flex-col justify-center rounded-md border border-line bg-white p-4 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-400">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">History Ticket</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Lihat &amp; hapus history</span>
                </a>
                <a href="{{ route('admin.notifications.index') }}" class="card-interactive flex min-h-[88px] flex-col justify-center rounded-md border border-line bg-white p-4 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-400">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Manajemen Notifikasi</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Push &amp; hapus notifikasi</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="card-interactive flex min-h-[88px] flex-col justify-center rounded-md border border-line bg-white p-4 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-400">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Manajemen Pengguna</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Tambah &amp; hapus akun</span>
                </a>
            </section>
        </div>
    @elseif ($isStaff)
        <x-slot name="header">
            <x-page-banner
                :title="'Selamat Datang, '.$currentUser->name.'!'"
                :subtitle="$roleWelcomeNote"
                :badge="$roleLabel"
                :meta="'ID: '.strtoupper($currentUser->username)"
            />
        </x-slot>

        <div class="space-y-8 lg:space-y-10">
            <section aria-label="Ringkasan Tiket Karyawan" class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4 xl:gap-5">
                <a href="{{ route('staff.tickets.create') }}" style="--stagger: 0" class="reveal-item card-interactive group flex flex-col justify-between overflow-hidden rounded-lg border border-sky-300 bg-white p-5 shadow-sm hover:border-sky-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-sky-700/60 dark:bg-slate-900 dark:hover:border-sky-400">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold text-sky-900 lg:text-sm dark:text-sky-300">Menunggu Approval IT</p>
                            <p x-data="countUp({{ $staffStats['pending_approval'] ?? 0 }})" x-text="display" class="mt-2 text-3xl font-semibold leading-none text-ink lg:text-4xl dark:text-white">{{ $staffStats['pending_approval'] ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">Tiket baru diajukan</p>
                        </div>
                        <span class="icon-badge-animated flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-sky-100 text-sky-800 dark:bg-sky-950/80 dark:text-sky-300">
                            <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-5 border-t border-line pt-3 dark:border-slate-800">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-ink dark:text-slate-200">Membuat Tiket</span>
                            <span class="font-semibold text-sky-800 group-hover:underline dark:text-sky-300">Buka &rsaquo;</span>
                        </div>
                        <div class="progress-bar-animated mt-3 h-1.5 w-full rounded-full bg-gradient-to-r from-[#0F2A6B] to-sky-400"></div>
                    </div>
                </a>

                <a href="{{ route('staff.tickets.create') }}" style="--stagger: 1" class="reveal-item card-interactive group flex flex-col justify-between overflow-hidden rounded-lg border border-amber-300 bg-white p-5 shadow-sm hover:border-amber-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-amber-700/60 dark:bg-slate-900 dark:hover:border-amber-400">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold text-amber-900 lg:text-sm dark:text-amber-300">Sedang Dikerjakan</p>
                            <p x-data="countUp({{ $staffStats['in_progress'] ?? 0 }})" x-text="display" class="mt-2 text-3xl font-semibold leading-none text-ink lg:text-4xl dark:text-white">{{ $staffStats['in_progress'] ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">Status In Progress</p>
                        </div>
                        <span class="icon-badge-animated flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-amber-100 text-amber-800 dark:bg-amber-950/80 dark:text-amber-300">
                            <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-5 border-t border-line pt-3 dark:border-slate-800">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-ink dark:text-slate-200">Status Tiket</span>
                            <span class="font-semibold text-amber-800 group-hover:underline dark:text-amber-300">Lihat &rsaquo;</span>
                        </div>
                        <div class="progress-bar-animated mt-3 h-1.5 w-full rounded-full bg-gradient-to-r from-amber-500 to-amber-400"></div>
                    </div>
                </a>

                <a href="{{ route('staff.tickets.history') }}" style="--stagger: 2" class="reveal-item card-interactive group flex flex-col justify-between overflow-hidden rounded-lg border border-emerald-300 bg-white p-5 shadow-sm hover:border-emerald-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-emerald-700/60 dark:bg-slate-900 dark:hover:border-emerald-400">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold text-emerald-900 lg:text-sm dark:text-emerald-300">Tiket Selesai</p>
                            <p x-data="countUp({{ $staffStats['completed'] ?? 0 }})" x-text="display" class="mt-2 text-3xl font-semibold leading-none text-ink lg:text-4xl dark:text-white">{{ $staffStats['completed'] ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">History tiket pribadi</p>
                        </div>
                        <span class="icon-badge-animated flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300">
                            <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-5 border-t border-line pt-3 dark:border-slate-800">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-ink dark:text-slate-200">History Ticket</span>
                            <span class="font-semibold text-emerald-800 group-hover:underline dark:text-emerald-300">Buka &rsaquo;</span>
                        </div>
                        <div class="progress-bar-animated mt-3 h-1.5 w-full rounded-full bg-gradient-to-r from-emerald-600 to-teal-400"></div>
                    </div>
                </a>

                <a href="{{ route('staff.notifications.index') }}" style="--stagger: 3" class="reveal-item card-interactive group flex flex-col justify-between overflow-hidden rounded-lg border border-indigo-300 bg-white p-5 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-indigo-700/60 dark:bg-slate-900 dark:hover:border-sky-400">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold text-primary lg:text-sm dark:text-indigo-300">Notifikasi</p>
                            <p x-data="countUp({{ $staffStats['notifications'] ?? 0 }})" x-text="display" class="mt-2 text-3xl font-semibold leading-none text-ink lg:text-4xl dark:text-white">{{ $staffStats['notifications'] ?? 0 }}</p>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-300">Seluruh notifikasi sistem</p>
                        </div>
                        <span class="icon-badge-animated flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-indigo-100 text-primary dark:bg-indigo-950/80 dark:text-indigo-300">
                            <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-5 border-t border-line pt-3 dark:border-slate-800">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-ink dark:text-slate-200">Manajemen Notifikasi</span>
                            <span class="font-semibold text-primary group-hover:underline dark:text-sky-300">Buka &rsaquo;</span>
                        </div>
                        <div class="progress-bar-animated mt-3 h-1.5 w-full rounded-full bg-gradient-to-r from-[#0F2A6B] to-amber-400"></div>
                    </div>
                </a>
            </section>

            <section aria-label="Akses Cepat 6 Fitur Staff" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <a href="{{ route('staff.tickets.create') }}" class="card-interactive flex min-h-[96px] flex-col justify-center rounded-md border border-line bg-white p-4 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-400">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Membuat Tiket</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Isi form request dan kirim untuk approval kepala staff IT</span>
                </a>
                <a href="{{ route('staff.service-catalog.index') }}" class="card-interactive flex min-h-[96px] flex-col justify-center rounded-md border border-line bg-white p-4 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-400">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Service Katalog</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Lihat dan pilih layanan yang tersedia</span>
                </a>
                <a href="{{ route('staff.tickets.history') }}" class="card-interactive flex min-h-[96px] flex-col justify-center rounded-md border border-line bg-white p-4 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-400">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">History Ticket</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Lihat dan hapus history tiket pribadi yang sudah dikerjakan</span>
                </a>
                <a href="{{ route('staff.help-center.index') }}" class="card-interactive flex min-h-[96px] flex-col justify-center rounded-md border border-line bg-white p-4 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-400">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Pusat Bantuan</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Cara menggunakan portal dan informasi alur layanan</span>
                </a>
                <a href="{{ route('staff.account.index') }}" class="card-interactive flex min-h-[96px] flex-col justify-center rounded-md border border-line bg-white p-4 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-400">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Akun</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Management password akun Anda</span>
                </a>
                <a href="{{ route('staff.notifications.index') }}" class="card-interactive flex min-h-[96px] flex-col justify-center rounded-md border border-line bg-white p-4 shadow-sm hover:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-400">
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Manajemen Notifikasi</span>
                    <span class="mt-1 text-xs text-slate-600 dark:text-slate-300">Menampilkan seluruh notifikasi sistem</span>
                </a>
            </section>
        </div>
    @elseif ($isHeadOfIt)
        <x-slot name="header">
            <x-page-banner
                :title="'Selamat Datang, '.$currentUser->name.'!'"
                :subtitle="$roleWelcomeNote"
                :badge="$roleLabel"
                :meta="'ID: '.strtoupper($currentUser->username)"
            />
        </x-slot>

        <div class="space-y-8">
            @if (session('status'))
                <div
                    role="status"
                    aria-live="polite"
                    class="rounded-md border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
                >
                    {{ session('status') }}
                </div>
            @endif

            {{-- 1. Ticket Tracker: Kepala staff dapat melihat semua progres tiket yang ada -> Menampilkan detail tugas --}}
            <section aria-labelledby="ithead-ticket-tracker-heading" style="--stagger: 0" class="reveal-item overflow-hidden rounded-lg border border-line border-t-4 border-t-primary bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:border-t-amber-400 dark:bg-slate-900">
                <div class="flex items-center gap-3.5 border-b border-line pb-4 dark:border-slate-800">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md bg-primary-soft text-primary dark:bg-slate-800 dark:text-amber-300">
                        <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v3a2 2 0 100 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 100-4V7z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8" />
                        </svg>
                    </span>
                    <div>
                        <h2 id="ithead-ticket-tracker-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            Ticket Tracker
                        </h2>
                        <p class="mt-0.5 text-sm text-ink-secondary dark:text-slate-300">
                            Kepala staff dapat melihat semua progres tiket yang ada dan membuka detail tugas.
                        </p>
                    </div>
                </div>

                @if (($itHeadTrackedTickets ?? collect())->isEmpty())
                    <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                        <p class="text-sm font-medium text-ink dark:text-slate-100">
                            Belum ada progres tiket yang tercatat.
                        </p>
                    </div>
                @else
                    <div class="mt-5 space-y-3">
                        @foreach ($itHeadTrackedTickets as $ticket)
                            <article class="flex flex-col gap-3 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-semibold text-primary dark:text-sky-300">{{ $ticket->ticket_code }}</span>
                                        <span class="rounded-sm border border-slate-400 bg-white px-2 py-0.5 text-xs font-semibold text-ink dark:border-slate-600 dark:bg-slate-900 dark:text-slate-200">
                                            {{ str_replace('_', ' ', ucfirst($ticket->status)) }}
                                        </span>
                                    </div>
                                    <h3 class="break-words text-sm font-semibold text-ink md:text-base dark:text-white">{{ $ticket->title }}</h3>
                                    @if ($ticket->progress_note)
                                        <p class="text-xs text-slate-600 dark:text-slate-300">Progres: {{ $ticket->progress_note }}</p>
                                    @endif
                                </div>

                                <a
                                    href="{{ route('it-head.monitoring.show', $ticket) }}"
                                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                                >
                                    Detail Tugas
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- 2. History Tugas & 3. Notifikasi --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 lg:gap-8">
                {{-- 2. History Tugas: Menampilkan seluruh history tugas yang pernah dikerjakan -> Detail tugas --}}
                <section aria-labelledby="ithead-history-tugas-heading" style="--stagger: 1" class="reveal-item rounded-lg border border-line border-t-4 border-t-emerald-600 bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:border-t-emerald-400 dark:bg-slate-900">
                    <div class="border-b border-line pb-4 dark:border-slate-800">
                        <h2 id="ithead-history-tugas-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            History Tugas
                        </h2>
                        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                            Menampilkan seluruh history tugas yang pernah dikerjakan.
                        </p>
                    </div>

                    @if (($itHeadHistoryTasks ?? collect())->isEmpty())
                        <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                            <p class="text-sm font-medium text-ink dark:text-slate-100">
                                Belum ada history tugas yang selesai dikerjakan.
                            </p>
                        </div>
                    @else
                        <div class="mt-5 space-y-3">
                            @foreach ($itHeadHistoryTasks as $task)
                                <article class="flex flex-col gap-3 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                                    <div class="min-w-0 space-y-1">
                                        <span class="text-xs font-semibold text-primary dark:text-sky-300">{{ $task->ticket_code }}</span>
                                        <h3 class="break-words text-sm font-semibold text-ink dark:text-white">{{ $task->title }}</h3>
                                        <p class="text-xs text-slate-600 dark:text-slate-300">
                                            Selesai {{ $task->completed_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Tidak tercatat' }}
                                        </p>
                                    </div>

                                    <a
                                        href="{{ route('it-head.monitoring.show', $task) }}"
                                        class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-xs font-semibold text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-700"
                                    >
                                        Detail Tugas
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- 3. Notifikasi: Menampilkan detail notifikasi -> Hapus notifikasi (validasi) --}}
                <section aria-labelledby="ithead-notifikasi-heading" style="--stagger: 2" class="reveal-item rounded-lg border border-line border-t-4 border-t-amber-500 bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:border-t-amber-400 dark:bg-slate-900">
                    <div class="border-b border-line pb-4 dark:border-slate-800">
                        <h2 id="ithead-notifikasi-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            Notifikasi
                        </h2>
                        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                            Menampilkan detail notifikasi beserta opsi hapus notifikasi.
                        </p>
                    </div>

                    @if (($itHeadNotifications ?? collect())->isEmpty())
                        <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                            <p class="text-sm font-medium text-ink dark:text-slate-100">
                                Belum ada notifikasi yang tersedia.
                            </p>
                        </div>
                    @else
                        <div class="mt-5 space-y-3">
                            @foreach ($itHeadNotifications as $notification)
                                <article class="space-y-3 rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                                    <div class="space-y-1">
                                        <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                            {{ $notification->ticket?->ticket_code ?? 'Notifikasi Sistem' }}
                                        </span>
                                        <p class="break-words text-sm text-ink dark:text-white">{{ $notification->message }}</p>
                                        <p class="text-xs text-slate-600 dark:text-slate-300">
                                            Pengirim: {{ $notification->sender?->name ?? 'Administrator' }} · {{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <a
                                            href="{{ route('it-head.notifications.show', $notification) }}"
                                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-3.5 py-2 text-xs font-semibold text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-700"
                                        >
                                            Detail Notifikasi
                                        </a>

                                        <button
                                            type="button"
                                            x-data=""
                                            x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-dash-notif-{{ $notification->id }}')"
                                            class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                        >
                                            Hapus Notifikasi
                                        </button>

                                        <x-modal name="confirm-delete-dash-notif-{{ $notification->id }}" focusable>
                                            <form method="POST" action="{{ route('it-head.notifications.destroy', $notification) }}" class="p-6 dark:bg-slate-900">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="redirect_to" value="dashboard">

                                                <h2 class="text-lg font-semibold text-ink dark:text-white">
                                                    Konfirmasi Hapus Notifikasi
                                                </h2>

                                                <p class="mt-2 text-sm text-ink-secondary dark:text-slate-300">
                                                    Apakah Anda yakin ingin menghapus notifikasi ini?
                                                </p>

                                                <div class="mt-6 flex flex-wrap justify-end gap-3">
                                                    <button
                                                        type="button"
                                                        x-on:click="$dispatch('close')"
                                                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                                                    >
                                                        Tidak
                                                    </button>

                                                    <button
                                                        type="submit"
                                                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                                    >
                                                        Ya, Hapus
                                                    </button>
                                                </div>
                                            </form>
                                        </x-modal>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        </div>
    @else
    {{-- Section 6: Welcoming & Larger Page Header per user request & spesifikasi-desain-ui.md --}}
    <x-slot name="header">
        <div class="rounded-lg border border-line bg-white p-6 shadow-sm md:p-8 lg:p-10 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-6 border-b-2 border-primary pb-6 lg:flex-row lg:items-center lg:justify-between lg:pb-8 dark:border-sky-400">
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center rounded-sm bg-primary px-3 py-1 text-xs font-semibold text-white md:text-sm dark:bg-sky-400 dark:text-slate-950">
                            {{ $roleLabel }}
                        </span>
                        <span class="inline-flex items-center rounded-sm border border-slate-300 bg-subtle px-3 py-1 text-xs font-medium text-ink-secondary md:text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            ID: {{ strtoupper($currentUser->username ?? 'USER') }} · {{ $currentUser->email }}
                        </span>
                    </div>

                    <h1 class="text-2xl font-semibold tracking-tight text-primary sm:text-3xl md:text-4xl lg:text-[42px] lg:leading-[1.15] dark:text-white">
                        Selamat Datang, {{ $currentUser->name }}!
                    </h1>

                    <p class="max-w-3xl text-sm leading-relaxed text-ink-secondary md:text-base lg:text-lg dark:text-slate-300">
                        {{ $roleWelcomeNote }}
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-3.5 self-start rounded-md border border-line bg-subtle px-5 py-4 lg:self-center dark:border-slate-700 dark:bg-slate-800/80">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md bg-indigo-50 text-[#4F46E5] dark:bg-slate-700 dark:text-indigo-300">
                        <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-medium text-ink-muted md:text-[13px] dark:text-slate-400">
                            Periode Akademik Aktif
                        </p>
                        <p class="text-xl font-semibold leading-tight text-ink lg:text-2xl dark:text-white">
                            2026/2027
                        </p>
                        <p class="text-sm font-medium text-primary lg:text-base dark:text-sky-300">
                            Semester Ganjil
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-ink-muted md:text-sm dark:text-slate-300">
                <p>
                    Modul aktif: <span class="font-semibold text-primary dark:text-sky-300" x-text="activeFeatureLabel">Dashboard Utama</span>
                </p>
                <p>
                    Status sesi: Terautentikasi di Portal ERP Internal MNC University
                </p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8 lg:space-y-10">
        {{-- Active Dummy Feature Panel when user selects a sidebar feature other than Dashboard --}}
        <section
            x-show="activeMenu !== 'dashboard'"
            x-cloak
            aria-live="polite"
            class="rounded-lg border border-primary/30 bg-white p-5 shadow-sm md:p-7 dark:border-sky-400/40 dark:bg-slate-900"
        >
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center rounded-sm border border-sky-200 bg-[#F0F9FF] px-2.5 py-1 text-xs font-medium text-[#0369A1] dark:border-sky-800 dark:bg-sky-950 dark:text-sky-200">
                        Modul Dummy (Segera Hadir)
                    </span>
                    <h2 class="mt-2 text-lg font-medium text-ink lg:text-xl dark:text-white" x-text="'Pratinjau Modul: ' + activeFeatureLabel">
                        Pratinjau Modul
                    </h2>
                    <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                        Halaman fitur <span class="font-medium text-primary dark:text-sky-300" x-text="activeFeatureLabel"></span> sedang disiapkan untuk akun <span class="font-medium">{{ $currentUser->username }}</span>. Pilih kembali Dashboard untuk melihat ringkasan utama.
                    </p>
                </div>

                <button
                    type="button"
                    x-on:click="selectFeature('dashboard', 'Dashboard Utama')"
                    class="btn-interactive inline-flex h-11 shrink-0 items-center justify-center rounded-md bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                >
                    Kembali ke Dashboard
                </button>
            </div>
        </section>

        {{-- Section 7: Kartu Statistik (4 cards inside 1 container) per spesifikasi-desain-ui.md --}}
        <section aria-label="Ringkasan Statistik Semester Ini" class="rounded-lg border border-line bg-white p-4 shadow-sm md:p-6 dark:border-slate-800 dark:bg-slate-900">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4 xl:gap-5">
                {{-- Card 1: Total Mata Kuliah Diampu --}}
                <button
                    type="button"
                    x-on:click="selectFeature('jadwal', 'Jadwal Perkuliahan')"
                    class="card-interactive group flex w-full flex-col justify-between rounded-md border border-line bg-white p-5 text-left hover:border-purple-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-700 dark:bg-slate-900 dark:hover:border-purple-400"
                >
                    <div class="flex items-start gap-4">
                        <span class="flex h-[60px] w-[60px] shrink-0 items-center justify-center rounded-md bg-purple-600/10 text-[#6D28D9] dark:bg-purple-500/20 dark:text-purple-300">
                            <svg aria-hidden="true" class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs text-ink-secondary lg:text-sm dark:text-slate-300">Total Mata Kuliah Diampu</p>
                            <p class="mt-1 text-[30px] font-medium leading-none text-ink lg:text-[36px] dark:text-white">0</p>
                            <p class="mt-1.5 text-xs text-ink-muted lg:text-[13px] dark:text-slate-400">Semester ini</p>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-line pt-4 dark:border-slate-700">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-ink dark:text-slate-200">Detail</span>
                            <span class="font-medium text-[#6D28D9] group-hover:underline dark:text-purple-300">Lihat &rsaquo;</span>
                        </div>
                        <div class="mt-3 h-1 w-full rounded-full bg-gradient-to-r from-[#8B5CF6] to-[#D946EF]"></div>
                    </div>
                </button>

                {{-- Card 2: Total Mahasiswa Diajar --}}
                <button
                    type="button"
                    x-on:click="selectFeature('data-mahasiswa', 'Data Mahasiswa')"
                    class="card-interactive group flex w-full flex-col justify-between rounded-md border border-line bg-white p-5 text-left hover:border-blue-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-700 dark:bg-slate-900 dark:hover:border-sky-400"
                >
                    <div class="flex items-start gap-4">
                        <span class="flex h-[60px] w-[60px] shrink-0 items-center justify-center rounded-md bg-blue-600/10 text-[#1D4ED8] dark:bg-sky-500/20 dark:text-sky-300">
                            <svg aria-hidden="true" class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs text-ink-secondary lg:text-sm dark:text-slate-300">Total Mahasiswa Diajar</p>
                            <p class="mt-1 text-[30px] font-medium leading-none text-ink lg:text-[36px] dark:text-white">0</p>
                            <p class="mt-1.5 text-xs text-ink-muted lg:text-[13px] dark:text-slate-400">Semester ini</p>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-line pt-4 dark:border-slate-700">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-ink dark:text-slate-200">Detail</span>
                            <span class="font-medium text-[#1D4ED8] group-hover:underline dark:text-sky-300">Lihat &rsaquo;</span>
                        </div>
                        <div class="mt-3 h-1 w-full rounded-full bg-gradient-to-r from-[#0EA5E9] to-[#2563EB]"></div>
                    </div>
                </button>

                {{-- Card 3: Total SKS Diampu --}}
                <button
                    type="button"
                    x-on:click="selectFeature('review-krs', 'Review & Approve KRS')"
                    class="card-interactive group flex w-full flex-col justify-between rounded-md border border-line bg-white p-5 text-left hover:border-emerald-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-700 dark:bg-slate-900 dark:hover:border-emerald-400"
                >
                    <div class="flex items-start gap-4">
                        <span class="flex h-[60px] w-[60px] shrink-0 items-center justify-center rounded-md bg-emerald-600/10 text-[#047857] dark:bg-emerald-500/20 dark:text-emerald-300">
                            <svg aria-hidden="true" class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs text-ink-secondary lg:text-sm dark:text-slate-300">Total SKS Diampu</p>
                            <p class="mt-1 text-[30px] font-medium leading-none text-ink lg:text-[36px] dark:text-white">0</p>
                            <p class="mt-1.5 text-xs text-ink-muted lg:text-[13px] dark:text-slate-400">Semester ini</p>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-line pt-4 dark:border-slate-700">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-ink dark:text-slate-200">Detail</span>
                            <span class="font-medium text-[#047857] group-hover:underline dark:text-emerald-300">Lihat &rsaquo;</span>
                        </div>
                        <div class="mt-3 h-1 w-full rounded-full bg-gradient-to-r from-[#10B981] to-[#14B8A6]"></div>
                    </div>
                </button>

                {{-- Card 4: Total Materi Diunggah --}}
                <button
                    type="button"
                    x-on:click="selectFeature('kelola-materi', 'Kelola Materi & Presensi')"
                    class="card-interactive group flex w-full flex-col justify-between rounded-md border border-line bg-white p-5 text-left hover:border-rose-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-700 dark:bg-slate-900 dark:hover:border-rose-400"
                >
                    <div class="flex items-start gap-4">
                        <span class="flex h-[60px] w-[60px] shrink-0 items-center justify-center rounded-md bg-rose-600/10 text-[#BE123C] dark:bg-rose-500/20 dark:text-rose-300">
                            <svg aria-hidden="true" class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs text-ink-secondary lg:text-sm dark:text-slate-300">Total Materi Diunggah</p>
                            <p class="mt-1 text-[30px] font-medium leading-none text-ink lg:text-[36px] dark:text-white">0</p>
                            <p class="mt-1.5 text-xs text-ink-muted lg:text-[13px] dark:text-slate-400">Semester ini</p>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-line pt-4 dark:border-slate-700">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-ink dark:text-slate-200">Detail</span>
                            <span class="font-medium text-[#BE123C] group-hover:underline dark:text-rose-300">Lihat &rsaquo;</span>
                        </div>
                        <div class="mt-3 h-1 w-full rounded-full bg-gradient-to-r from-[#F43F5E] to-[#EC4899]"></div>
                    </div>
                </button>
            </div>
        </section>

        {{-- Section 8: Jadwal Kuliah Hari Ini per spesifikasi-desain-ui.md --}}
        <section aria-labelledby="jadwal-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm lg:p-[30px] dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 id="jadwal-heading" class="text-base font-medium text-ink lg:text-xl dark:text-white">
                        Jadwal Kuliah Hari Ini
                    </h2>
                    <p class="mt-1 text-[13px] text-ink-secondary lg:text-base dark:text-slate-300">
                        Ringkasan jadwal perkuliahan untuk hari ini.
                    </p>

                    {{-- Interactive UI state switcher to preview Empty / Sample Dummy / Loading / Error states (section 12.1) --}}
                    <div class="mt-3 flex flex-wrap gap-2" role="group" aria-label="Simulasi status jadwal">
                        <button
                            type="button"
                            x-on:click="scheduleState = 'empty'"
                            x-bind:aria-pressed="(scheduleState === 'empty').toString()"
                            x-bind:class="scheduleState === 'empty' ? 'bg-primary text-white dark:bg-sky-400 dark:text-slate-950' : 'bg-subtle text-ink-secondary hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200'"
                            class="btn-interactive min-h-[44px] rounded-sm border border-slate-400 px-3 text-xs font-medium dark:border-slate-600"
                        >
                            State Kosong
                        </button>
                        <button
                            type="button"
                            x-on:click="scheduleState = 'populated'"
                            x-bind:aria-pressed="(scheduleState === 'populated').toString()"
                            x-bind:class="scheduleState === 'populated' ? 'bg-primary text-white dark:bg-sky-400 dark:text-slate-950' : 'bg-subtle text-ink-secondary hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200'"
                            class="btn-interactive min-h-[44px] rounded-sm border border-slate-400 px-3 text-xs font-medium dark:border-slate-600"
                        >
                            Contoh Data Dummy
                        </button>
                        <button
                            type="button"
                            x-on:click="scheduleState = 'loading'"
                            x-bind:aria-pressed="(scheduleState === 'loading').toString()"
                            x-bind:class="scheduleState === 'loading' ? 'bg-primary text-white dark:bg-sky-400 dark:text-slate-950' : 'bg-subtle text-ink-secondary hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200'"
                            class="btn-interactive min-h-[44px] rounded-sm border border-slate-400 px-3 text-xs font-medium dark:border-slate-600"
                        >
                            State Loading
                        </button>
                        <button
                            type="button"
                            x-on:click="scheduleState = 'error'"
                            x-bind:aria-pressed="(scheduleState === 'error').toString()"
                            x-bind:class="scheduleState === 'error' ? 'bg-primary text-white dark:bg-sky-400 dark:text-slate-950' : 'bg-subtle text-ink-secondary hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200'"
                            class="btn-interactive min-h-[44px] rounded-sm border border-slate-400 px-3 text-xs font-medium dark:border-slate-600"
                        >
                            State Error
                        </button>
                    </div>
                </div>

                {{-- Badge "Total" per section 2.1 & 8 --}}
                <div class="flex h-16 min-w-[68px] flex-col items-center justify-center self-start rounded-sm border border-[#E0F2FE] bg-[#F0F9FF] px-3 text-[#0369A1] dark:border-sky-800 dark:bg-sky-950 dark:text-sky-200">
                    <span class="text-[11px] font-normal lg:text-[13px]">Total</span>
                    <span class="text-lg font-semibold leading-tight lg:text-2xl" x-text="scheduleState === 'populated' ? '1' : '0'">0</span>
                </div>
            </div>

            {{-- Empty state (default per screenshot & section 8) --}}
            <div
                x-show="scheduleState === 'empty'"
                class="mt-5 rounded-sm border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60"
            >
                <p class="text-sm font-normal text-ink lg:text-base dark:text-slate-100">
                    Tidak ada jadwal kuliah untuk hari ini.
                </p>
                <p class="mt-1 text-xs text-ink-muted lg:text-[13px] dark:text-slate-300">
                    Nikmati waktunya, cek lagi besok ya.
                </p>
            </div>

            {{-- Populated state with explicitly labeled dummy preview item per section 8.1 --}}
            <div
                x-show="scheduleState === 'populated'"
                x-cloak
                class="mt-5 rounded-sm border border-line bg-white p-4 dark:border-slate-700 dark:bg-slate-800"
            >
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="inline-block rounded-sm bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-900 dark:bg-amber-950 dark:text-amber-200">
                            [DATA DUMMY CONTOH]
                        </span>
                        <p class="mt-1 text-sm font-medium text-ink lg:text-base dark:text-white">
                            08:00 - 10:30 · Pemrograman Web Lanjut
                        </p>
                        <p class="text-xs text-ink-muted lg:text-[13px] dark:text-slate-300">
                            Kelas A · Ruang 3.04 · 3 SKS
                        </p>
                    </div>
                    <button
                        type="button"
                        x-on:click="selectFeature('kelola-materi', 'Kelola Materi & Presensi')"
                        class="btn-interactive inline-flex h-11 items-center justify-center rounded-md bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover dark:bg-sky-400 dark:text-slate-950"
                    >
                        Masuk Kelas
                    </button>
                </div>
            </div>

            {{-- Loading state per section 12.1 --}}
            <div
                x-show="scheduleState === 'loading'"
                x-cloak
                role="status"
                aria-live="polite"
                class="mt-5 rounded-sm border border-line bg-subtle p-6 dark:border-slate-700 dark:bg-slate-800/60"
            >
                <div class="mx-auto max-w-md space-y-3 text-center">
                    <div class="mx-auto h-4 w-3/4 animate-pulse rounded-sm bg-slate-300 motion-reduce:animate-none dark:bg-slate-700"></div>
                    <div class="mx-auto h-3 w-1/2 animate-pulse rounded-sm bg-slate-300 motion-reduce:animate-none dark:bg-slate-700"></div>
                    <p class="text-xs text-ink-secondary dark:text-slate-300">Memuat jadwal perkuliahan hari ini...</p>
                </div>
            </div>

            {{-- Error state per section 12.1 --}}
            <div
                x-show="scheduleState === 'error'"
                x-cloak
                role="alert"
                class="mt-5 rounded-sm border border-rose-300 bg-rose-50 p-6 text-center dark:border-rose-800 dark:bg-rose-950/50"
            >
                <p class="text-sm font-medium text-rose-900 dark:text-rose-200">
                    Gagal memuat jadwal perkuliahan hari ini.
                </p>
                <p class="mt-1 text-xs text-rose-800 dark:text-rose-300">
                    Periksa koneksi jaringan internal atau muat ulang jadwal.
                </p>
                <button
                    type="button"
                    x-on:click="scheduleState = 'empty'"
                    class="btn-interactive mt-3 inline-flex h-11 items-center justify-center rounded-md bg-rose-800 px-4 text-xs font-semibold text-white hover:bg-rose-900 dark:bg-rose-400 dark:text-slate-950"
                >
                    Coba lagi
                </button>
            </div>

            <div class="mt-5 h-1 w-full rounded-full bg-[#EEF2F7] dark:bg-slate-800"></div>
        </section>

        {{-- Section 9: Presensi Mahasiswa & Kegiatan Perkuliahan --}}
        <section aria-label="Presensi dan Kegiatan Perkuliahan" class="grid grid-cols-1 gap-6 lg:grid-cols-2 lg:gap-[30px]">
            {{-- Card 1: Presensi Mahasiswa --}}
            <div class="flex flex-col justify-between rounded-lg border border-line bg-white p-[22px] shadow-sm lg:p-[30px] dark:border-slate-800 dark:bg-slate-900">
                <div>
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-base font-medium text-ink lg:text-xl dark:text-white">
                                Presensi Mahasiswa
                            </h2>
                            <p class="mt-1 text-[13px] text-ink-secondary lg:text-base dark:text-slate-300">
                                Persentase kehadiran mahasiswa pada semester aktif.
                            </p>
                        </div>

                        <div class="flex min-w-[78px] flex-col items-center justify-center rounded-sm border border-[#EDE9FE] bg-[#F5F3FF] px-3 py-2 text-[#6D28D9] dark:border-purple-800 dark:bg-purple-950 dark:text-purple-200">
                            <span class="text-[11px] lg:text-[13px]">Kehadiran</span>
                            <span class="text-lg font-semibold lg:text-2xl">0%</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="flex items-center justify-between text-xs font-medium text-ink-secondary lg:text-sm dark:text-slate-300">
                            <span>Progress</span>
                            <span>0%</span>
                        </div>
                        <div
                            role="progressbar"
                            aria-label="Persentase kehadiran mahasiswa"
                            aria-valuenow="0"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            class="mt-2 h-2 w-full overflow-hidden rounded-full bg-[#EEF2F7] dark:bg-slate-800"
                        >
                            <div class="h-full w-0 rounded-full bg-[#6D28D9]"></div>
                        </div>
                        <p class="mt-2 text-xs text-ink-muted lg:text-[13px] dark:text-slate-300">
                            Belum ada mahasiswa yang melakukan presensi
                        </p>
                    </div>
                </div>

                <div class="mt-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <button
                            type="button"
                            x-on:click="selectFeature('kelola-materi', 'Kelola Materi & Presensi')"
                            class="btn-interactive inline-flex h-12 items-center justify-center rounded-[10px] bg-[#6D28D9] px-5 text-sm font-semibold text-white hover:bg-[#5B21B6] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#6D28D9] focus-visible:ring-offset-2 lg:text-base"
                        >
                            Rekap Presensi
                        </button>
                        <span class="text-xs text-ink-muted lg:text-sm dark:text-slate-300">
                            Lihat ringkasan &amp; detail
                        </span>
                    </div>
                    <div class="mt-4 h-1 w-full rounded-full bg-gradient-to-r from-[#7C3AED] to-[#D946EF]"></div>
                </div>
            </div>

            {{-- Card 2: Kegiatan Perkuliahan --}}
            <div class="flex flex-col justify-between rounded-lg border border-[#FED7AA] bg-white p-[22px] shadow-sm lg:p-[30px] dark:border-orange-900/70 dark:bg-slate-900">
                <div>
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-base font-medium text-ink lg:text-xl dark:text-white">
                                Kegiatan Perkuliahan
                            </h2>
                            <p class="mt-1 text-[13px] text-ink-secondary lg:text-base dark:text-slate-300">
                                Realisasi pertemuan perkuliahan hingga akhir semester.
                            </p>
                        </div>

                        <div class="flex min-w-[78px] flex-col items-center justify-center rounded-sm border border-[#FFEDD5] bg-[#FFF7ED] px-3 py-2 text-[#C2410C] dark:border-orange-800 dark:bg-orange-950 dark:text-orange-200">
                            <span class="text-[11px] lg:text-[13px]">Terlaksana</span>
                            <span class="text-lg font-semibold lg:text-2xl">0%</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="flex items-center justify-between text-xs font-medium text-ink-secondary lg:text-sm dark:text-slate-300">
                            <span>Progress</span>
                            <span>0%</span>
                        </div>
                        <div
                            role="progressbar"
                            aria-label="Persentase kegiatan perkuliahan terlaksana"
                            aria-valuenow="0"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            class="mt-2 h-2 w-full overflow-hidden rounded-full bg-[#EEF2F7] dark:bg-slate-800"
                        >
                            <div class="h-full w-0 rounded-full bg-[#C2410C]"></div>
                        </div>
                        <p class="mt-2 text-xs text-ink-muted lg:text-[13px] dark:text-slate-300">
                            Belum ada kegiatan perkuliahan
                        </p>
                    </div>
                </div>

                <div class="mt-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <button
                            type="button"
                            x-on:click="selectFeature('input-rps', 'Input RPS')"
                            class="btn-interactive inline-flex h-12 items-center justify-center rounded-[10px] bg-[#C2410C] px-5 text-sm font-semibold text-white hover:bg-[#9A3412] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C2410C] focus-visible:ring-offset-2 lg:text-base"
                        >
                            Lihat Detail
                        </button>
                        <span class="text-xs text-ink-muted lg:text-sm dark:text-slate-300">
                            Pantau realisasi pertemuan
                        </span>
                    </div>
                    <div class="mt-4 h-1 w-full rounded-full bg-gradient-to-r from-[#F97316] to-[#F59E0B]"></div>
                </div>
            </div>
        </section>

        {{-- Section 10: Quick Action (3 shortcut cards) per spesifikasi-desain-ui.md --}}
        <section aria-label="Pintasan Cepat" class="grid grid-cols-1 gap-5 md:grid-cols-3 lg:gap-[30px]">
            <a
                href="#input-nilai"
                x-on:click.prevent="selectFeature('input-nilai', 'Input Nilai')"
                class="card-interactive flex h-[130px] flex-col items-center justify-center rounded-md border border-line bg-white p-4 text-center shadow-sm hover:border-purple-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:h-[155px] dark:border-slate-800 dark:bg-slate-900 dark:hover:border-purple-400"
            >
                <span class="mb-3 flex h-[52px] w-[52px] items-center justify-center rounded-md bg-purple-600/10 text-[#6B21A8] dark:bg-purple-500/20 dark:text-purple-300">
                    <svg aria-hidden="true" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </span>
                <span class="text-lg font-medium text-[#6B21A8] lg:text-[22px] dark:text-purple-300">
                    Input Nilai
                </span>
            </a>

            <a
                href="#kelola-materi"
                x-on:click.prevent="selectFeature('kelola-materi', 'Kelola Materi & Presensi')"
                class="card-interactive flex h-[130px] flex-col items-center justify-center rounded-md border border-line bg-white p-4 text-center shadow-sm hover:border-orange-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:h-[155px] dark:border-slate-800 dark:bg-slate-900 dark:hover:border-orange-400"
            >
                <span class="mb-3 flex h-[52px] w-[52px] items-center justify-center rounded-md bg-orange-600/10 text-[#C2410C] dark:bg-orange-500/20 dark:text-orange-300">
                    <svg aria-hidden="true" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="2" y="3" width="20" height="14" rx="2" />
                        <path stroke-linecap="round" d="M8 21h8M12 17v4" />
                    </svg>
                </span>
                <span class="text-lg font-medium text-[#C2410C] lg:text-[22px] dark:text-orange-300">
                    Kelola Materi
                </span>
            </a>

            <a
                href="#laporan-bkd"
                x-on:click.prevent="selectFeature('laporan-bkd', 'Generate Laporan BKD')"
                class="card-interactive flex h-[130px] flex-col items-center justify-center rounded-md border border-line bg-white p-4 text-center shadow-sm hover:border-teal-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:h-[155px] dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-400"
            >
                <span class="mb-3 flex h-[52px] w-[52px] items-center justify-center rounded-md bg-teal-600/10 text-[#1F6E7A] dark:bg-teal-500/20 dark:text-teal-300">
                    <svg aria-hidden="true" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </span>
                <span class="text-lg font-medium text-[#1F6E7A] lg:text-[22px] dark:text-teal-300">
                    Laporan BKD
                </span>
            </a>
        </section>
    </div>
    @endif
</x-app-layout>
