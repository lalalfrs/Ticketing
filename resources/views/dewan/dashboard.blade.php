@php
    $currentUser = Auth::user();
@endphp

<x-app-layout title="Dashboard Dewan">
    <x-slot name="header">
        <x-page-banner
            :title="'Selamat Datang, '.$currentUser->name.'!'"
            subtitle="Tinjau tiket kiriman Kepala Staff IT, putuskan persetujuan permintaan, periksa history tiket, dan kelola notifikasi masuk."
            badge="Dewan (Kepala KSR)"
            :meta="'ID: '.strtoupper($currentUser->username)"
        />
    </x-slot>

    <div class="space-y-8 lg:space-y-10">
        @if (session('status'))
            <div
                role="status"
                aria-live="polite"
                class="rounded-md border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
            >
                {{ session('status') }}
            </div>
        @endif

        {{-- 4 fitur utama Dewan: Manajemen Tiket, Persetujuan Permintaan, History Tiket, Manajemen Notifikasi --}}
        <section aria-labelledby="fitur-dewan-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-6 dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="fitur-dewan-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Menu Utama Dewan
                </h2>
                <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                    Pilih salah satu fitur di bawah untuk menindaklanjuti tiket dan notifikasi.
                </p>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4 xl:gap-5">
                <a
                    href="{{ route('dewan.tickets.index') }}"
                    class="card-interactive group flex flex-col justify-between rounded-md border border-line bg-white p-5 shadow-sm hover:border-sky-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-700 dark:bg-slate-900 dark:hover:border-sky-400"
                >
                    <div>
                        <div class="flex items-center gap-4">
                            <span class="icon-badge-animated flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-sky-50 text-sky-700 dark:bg-slate-800 dark:text-sky-300">
                                <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v3a2 2 0 100 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 100-4V7z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-ink-secondary dark:text-slate-300">Manajemen Tiket</p>
                                <p class="mt-0.5 text-3xl font-semibold text-ink dark:text-white">{{ $stats['from_it_head'] }}</p>
                                <p class="text-xs text-ink-muted dark:text-slate-400">Tiket dari Kepala Staff IT</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 border-t border-line pt-3 dark:border-slate-800">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-ink-secondary dark:text-slate-300">{{ $stats['in_progress'] }} in progress, {{ $stats['rejected_ksr'] }} direject</span>
                            <span class="font-semibold text-sky-700 dark:text-sky-300">Buka</span>
                        </div>
                        <div class="mt-3 h-1 w-full rounded-full bg-gradient-to-r from-sky-500 to-blue-600"></div>
                    </div>
                </a>

                <a
                    href="{{ route('dewan.approvals.index') }}"
                    class="card-interactive group flex flex-col justify-between rounded-md border border-line bg-white p-5 shadow-sm hover:border-emerald-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-700 dark:bg-slate-900 dark:hover:border-emerald-400"
                >
                    <div>
                        <div class="flex items-center gap-4">
                            <span class="icon-badge-animated flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-emerald-50 text-emerald-700 dark:bg-slate-800 dark:text-emerald-300">
                                <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-ink-secondary dark:text-slate-300">Persetujuan Permintaan</p>
                                <p class="mt-0.5 text-3xl font-semibold text-ink dark:text-white">{{ $stats['pending_ksr'] }}</p>
                                <p class="text-xs text-ink-muted dark:text-slate-400">Menunggu keputusan Kepala KSR</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 border-t border-line pt-3 dark:border-slate-800">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-ink-secondary dark:text-slate-300">Setujui atau tolak permintaan</span>
                            <span class="font-semibold text-emerald-700 dark:text-emerald-300">Proses</span>
                        </div>
                        <div class="mt-3 h-1 w-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                    </div>
                </a>

                <a
                    href="{{ route('dewan.history.index') }}"
                    class="card-interactive group flex flex-col justify-between rounded-md border border-line bg-white p-5 shadow-sm hover:border-purple-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-700 dark:bg-slate-900 dark:hover:border-purple-400"
                >
                    <div>
                        <div class="flex items-center gap-4">
                            <span class="icon-badge-animated flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-purple-50 text-purple-700 dark:bg-slate-800 dark:text-purple-300">
                                <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.05 11a9 9 0 111.45 5.45M3 16v-5h5" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-ink-secondary dark:text-slate-300">History Tiket</p>
                                <p class="mt-0.5 text-3xl font-semibold text-ink dark:text-white">{{ $stats['history_total'] }}</p>
                                <p class="text-xs text-ink-muted dark:text-slate-400">Seluruh tiket yang pernah dibuat</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 border-t border-line pt-3 dark:border-slate-800">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-ink-secondary dark:text-slate-300">Lihat detail tiap tiket</span>
                            <span class="font-semibold text-purple-700 dark:text-purple-300">Riwayat</span>
                        </div>
                        <div class="mt-3 h-1 w-full rounded-full bg-gradient-to-r from-violet-500 to-fuchsia-500"></div>
                    </div>
                </a>

                <a
                    href="{{ route('dewan.notifications.index') }}"
                    class="card-interactive group flex flex-col justify-between rounded-md border border-line bg-white p-5 shadow-sm hover:border-orange-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-700 dark:bg-slate-900 dark:hover:border-orange-400"
                >
                    <div>
                        <div class="flex items-center gap-4">
                            <span class="icon-badge-animated flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-orange-50 text-orange-700 dark:bg-slate-800 dark:text-orange-300">
                                <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-ink-secondary dark:text-slate-300">Manajemen Notifikasi</p>
                                <p class="mt-0.5 text-3xl font-semibold text-ink dark:text-white">{{ $stats['notifications_total'] }}</p>
                                <p class="text-xs text-ink-muted dark:text-slate-400">Notifikasi masuk untuk Dewan</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 border-t border-line pt-3 dark:border-slate-800">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-ink-secondary dark:text-slate-300">Detail atau hapus notifikasi</span>
                            <span class="font-semibold text-orange-700 dark:text-orange-300">Kelola</span>
                        </div>
                        <div class="mt-3 h-1 w-full rounded-full bg-gradient-to-r from-orange-500 to-amber-500"></div>
                    </div>
                </a>
            </div>
        </section>

        {{-- Ringkasan antrean persetujuan & notifikasi terbaru --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 lg:gap-8">
            <section aria-labelledby="dewan-pending-summary-heading" class="rounded-lg border border-line border-t-4 border-t-primary bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:border-t-amber-400 dark:bg-slate-900">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
                    <div>
                        <h2 id="dewan-pending-summary-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            Permintaan Menunggu Persetujuan
                        </h2>
                        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                            Tiket dari Kepala Staff IT yang siap diputuskan oleh Dewan.
                        </p>
                    </div>
                    <a
                        href="{{ route('dewan.approvals.index') }}"
                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800"
                    >
                        Lihat Semua
                    </a>
                </div>

                @if ($recentPendingApprovals->isEmpty())
                    <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                        <p class="text-sm font-medium text-ink dark:text-slate-100">
                            Belum ada permintaan tiket yang menunggu persetujuan Kepala KSR.
                        </p>
                        <p class="mt-1 text-xs text-ink-muted dark:text-slate-300">
                            Tiket akan muncul di sini setelah disetujui oleh Kepala Staff IT.
                        </p>
                    </div>
                @else
                    <div class="mt-5 space-y-3">
                        @foreach ($recentPendingApprovals as $ticket)
                            <article class="flex flex-col gap-3 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                                <div class="min-w-0 space-y-1">
                                    <span class="text-xs font-semibold text-primary dark:text-sky-300">{{ $ticket->ticket_code }}</span>
                                    <h3 class="break-words text-sm font-semibold text-ink dark:text-white">{{ $ticket->title }}</h3>
                                    <p class="text-xs text-slate-600 dark:text-slate-300">
                                        Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }} · Estimasi: {{ $ticket->estimated_duration ?: 'Belum diisi' }}
                                    </p>
                                </div>
                                <a
                                    href="{{ route('dewan.approvals.index', ['ticket' => $ticket->id]) }}"
                                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-xs font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                                >
                                    Tindak Lanjuti
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <section aria-labelledby="dewan-notif-summary-heading" class="rounded-lg border border-line border-t-4 border-t-amber-500 bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:border-t-amber-400 dark:bg-slate-900">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
                    <div>
                        <h2 id="dewan-notif-summary-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            Notifikasi Terbaru
                        </h2>
                        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                            Pemberitahuan tiket terbaru yang masuk untuk Dewan.
                        </p>
                    </div>
                    <a
                        href="{{ route('dewan.notifications.index') }}"
                        class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800"
                    >
                        Kelola Notifikasi
                    </a>
                </div>

                @if ($recentNotifications->isEmpty())
                    <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                        <p class="text-sm font-medium text-ink dark:text-slate-100">
                            Belum ada notifikasi masuk saat ini.
                        </p>
                        <p class="mt-1 text-xs text-ink-muted dark:text-slate-300">
                            Notifikasi dari administrator atau sistem tiket akan tampil di sini.
                        </p>
                    </div>
                @else
                    <div class="mt-5 space-y-3">
                        @foreach ($recentNotifications as $notification)
                            <article class="flex flex-col gap-3 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                                <div class="min-w-0 space-y-1">
                                    <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                        {{ $notification->ticket?->ticket_code ?? 'Notifikasi Umum' }}
                                    </span>
                                    <p class="line-clamp-2 break-words text-sm text-ink dark:text-white">{{ $notification->message }}</p>
                                    <p class="text-xs text-slate-600 dark:text-slate-300">
                                        {{ $notification->sent_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                    </p>
                                </div>
                                <a
                                    href="{{ route('dewan.notifications.show', $notification) }}"
                                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-xs font-semibold text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-700"
                                >
                                    Detail
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
