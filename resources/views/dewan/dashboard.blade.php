@php
    $currentUser = Auth::user();
@endphp

<x-app-layout title="Dashboard Kepala KSR">
    <x-slot name="header">
        <x-page-banner
            :title="'Selamat Datang, '.$currentUser->name.'!'"
            subtitle="Tinjau ticket kiriman Kepala Staff IT, putuskan persetujuan permintaan, periksa history ticket, dan kelola notifikasi masuk."
            badge="Kepala KSR"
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
        <section aria-labelledby="fitur-dewan-heading" class="rounded-md border border-line bg-white p-5 md:p-6 dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="fitur-dewan-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Menu Utama Kepala KSR
                </h2>
                <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                    Pilih salah satu fitur di bawah untuk menindaklanjuti ticket dan notifikasi.
                </p>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-px overflow-hidden rounded-md border border-line bg-line sm:grid-cols-2 xl:grid-cols-4 dark:border-slate-800 dark:bg-slate-800">
                <x-stat-tile label="Ticket dari Kepala Staff IT" :value="$stats['from_it_head']" :caption="$stats['in_progress'].' in progress, '.$stats['rejected_ksr'].' ditolak'" action="Kelola ticket" :href="route('dewan.tickets.index')" />
                <x-stat-tile status="sky" label="Menunggu keputusan" :value="$stats['pending_ksr']" caption="Perlu persetujuan Kepala KSR" action="Tinjau permintaan" :href="route('dewan.approvals.index')" />
                <x-stat-tile label="History ticket" :value="$stats['history_total']" caption="Seluruh ticket yang pernah dibuat" action="Lihat riwayat" :href="route('dewan.history.index')" />
                <x-stat-tile label="Notifikasi masuk" :value="$stats['notifications_total']" caption="Untuk Kepala KSR" action="Kelola notifikasi" :href="route('dewan.notifications.index')" />
            </div>
        </section>

        {{-- Ringkasan antrean persetujuan & notifikasi terbaru --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 lg:gap-8">
            <section aria-labelledby="dewan-pending-summary-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
                    <div>
                        <h2 id="dewan-pending-summary-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            Permintaan Menunggu Persetujuan
                        </h2>
                        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                            Ticket dari Kepala Staff IT yang siap diputuskan oleh Kepala KSR.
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
                            Belum ada permintaan ticket yang menunggu persetujuan Kepala KSR.
                        </p>
                        <p class="mt-1 text-xs text-ink-muted dark:text-slate-300">
                            Ticket akan muncul di sini setelah disetujui oleh Kepala Staff IT.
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

            <section aria-labelledby="dewan-notif-summary-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
                    <div>
                        <h2 id="dewan-notif-summary-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                            Notifikasi Terbaru
                        </h2>
                        <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                            Pemberitahuan ticket terbaru yang masuk untuk Kepala KSR.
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
                            Notifikasi dari administrator atau sistem ticket akan tampil di sini.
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

        {{-- Status Pengerjaan Ticket (Tracker untuk Kepala KSR) --}}
        <section aria-labelledby="dewan-progress-tracker-heading" class="rounded-md border border-line bg-white p-5 md:p-7 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-4 dark:border-slate-800">
                <div>
                    <h2 id="dewan-progress-tracker-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                        Status Pengerjaan Ticket
                    </h2>
                    <p class="mt-1 text-sm text-ink-secondary dark:text-slate-300">
                        Pantau status pengerjaan terkini dan catatan progres dari masing-masing ticket.
                    </p>
                </div>
                <a
                    href="{{ route('dewan.history.index') }}"
                    class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800"
                >
                    Lihat Semua Riwayat
                </a>
            </div>

            @if (($trackedTickets ?? collect())->isEmpty())
                <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-medium text-ink dark:text-slate-100">
                        Belum ada ticket yang tercatat saat ini.
                    </p>
                </div>
            @else
                <div class="mt-5 space-y-3">
                    @foreach ($trackedTickets as $ticket)
                        <article class="flex flex-col gap-3 rounded-md border border-line bg-subtle p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700 dark:bg-slate-800/70">
                            <div class="min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold text-primary dark:text-sky-300">{{ $ticket->ticket_code }}</span>
                                    <span class="rounded-sm border px-2.5 py-0.5 text-xs font-semibold {{ $ticket->workStatusBadgeClass() }}">
                                        {{ $ticket->workStatusLabel() }}
                                    </span>
                                    @if ($ticket->urgencyLabel())
                                        <span class="rounded-sm border border-slate-400/60 bg-white px-2 py-0.5 text-xs font-medium text-ink dark:border-slate-600 dark:bg-slate-900 dark:text-slate-200">
                                            {{ $ticket->urgencyLabel() }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="break-words text-sm font-semibold text-ink md:text-base dark:text-white">{{ $ticket->title }}</h3>

                                <p class="text-xs text-slate-600 dark:text-slate-300">
                                    Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }}
                                    @if ($ticket->estimated_duration)
                                        · Estimasi: {{ $ticket->estimated_duration }}
                                    @endif
                                    · Diperbarui {{ $ticket->updated_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                                </p>

                                <p class="text-xs text-ink-secondary dark:text-slate-200">
                                    <span class="font-semibold">Status pengerjaan:</span>
                                    {{ $ticket->progress_note ?: $ticket->workStatusLabel() }}
                                </p>
                            </div>

                            <a
                                href="{{ route('dewan.history.show', $ticket) }}"
                                class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-xs font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                            >
                                Lihat Detail
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>