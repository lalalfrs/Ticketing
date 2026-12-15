<x-app-layout title="Activity Logs">
    <x-slot name="header">
        <x-page-banner
            title="Activity Logs"
            subtitle="Pilih aktivitas yang ingin dilihat: progres ticket, aktivitas login dan logout user, atau history ticket."
            badge="Administrator"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas px-3.5 py-2 text-xs font-semibold text-mnc-navy hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas dark:text-sky-300 dark:hover:bg-ws-hover dark:focus-visible:ring-sky-400"
                >
                    ← Kembali ke Dashboard
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <div class="space-y-5">
        {{-- Pilih aktivitas yang ingin dilihat (3 Bento cards) --}}
        <section aria-labelledby="pilih-aktivitas-heading" class="rounded-2xl border border-ws-light-border bg-white p-5 dark:border-ws-border dark:bg-ws-surface">
            <h2 id="pilih-aktivitas-heading" class="text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                Pilih Aktivitas yang Ingin Dilihat
            </h2>

            <div class="mt-3.5 grid grid-cols-1 gap-3 md:grid-cols-3">
                <a
                    href="{{ route('admin.tickets.tracking') }}"
                    class="btn-interactive flex min-h-[68px] flex-col justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas/60 px-4 py-3 hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover"
                >
                    <span class="text-sm font-semibold text-mnc-navy dark:text-sky-300">Progres Ticket</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Lihat semua progres ticket yang ada</span>
                </a>

                <div
                    aria-current="page"
                    class="flex min-h-[68px] flex-col justify-center rounded-xl bg-mnc-navy px-4 py-3 text-white dark:bg-mnc-blue"
                >
                    <span class="text-sm font-semibold text-white">Aktivitas Login &amp; Logout User</span>
                    <span class="mt-0.5 text-xs text-sky-200 dark:text-blue-100">Sedang ditampilkan di bawah</span>
                </div>

                <a
                    href="{{ route('admin.tickets.history') }}"
                    class="btn-interactive flex min-h-[68px] flex-col justify-center rounded-xl border border-ws-light-border bg-ws-light-canvas/60 px-4 py-3 hover:border-mnc-blue hover:bg-ws-light-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-mnc-blue dark:border-ws-border dark:bg-ws-canvas/60 dark:hover:border-sky-400 dark:hover:bg-ws-hover"
                >
                    <span class="text-sm font-semibold text-mnc-navy dark:text-sky-300">History Ticket</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Lihat seluruh ticket yang pernah dibuat</span>
                </a>
            </div>
        </section>

        {{-- Aktivitas login dan logout user --}}
        <section
            aria-labelledby="log-auth-heading"
            class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
        >
            <div class="flex items-center gap-2.5">
                <h2 id="log-auth-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
                    Aktivitas Login dan Logout User
                </h2>
                <span class="rounded-full bg-white px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-mnc-navy dark:bg-[#0B1325] dark:text-sky-300">
                    {{ $logs->count() }}
                </span>
            </div>

            @if ($logs->isEmpty())
                <div class="mt-4 rounded-xl border border-[#D6E2F5] bg-white p-8 text-center dark:border-[#22365A] dark:bg-[#0B1325]">
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                        Belum ada catatan aktivitas login atau logout user.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Setiap kali pengguna masuk atau keluar dari portal, catatan akan tersimpan di sini.
                    </p>
                </div>
            @else
                <div class="mt-4 space-y-3 md:hidden">
                    @foreach ($logs as $log)
                        <div class="rounded-xl border border-[#D6E2F5] bg-white p-4 dark:border-[#22365A] dark:bg-[#0B1325]">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                    {{ $log->user?->name ?? 'Pengguna Terhapus' }}
                                </p>
                                @if ($log->action === \App\Models\ActivityLog::ACTION_LOGIN)
                                    <span class="rounded-full border border-emerald-600/40 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-900 dark:border-emerald-500/50 dark:bg-emerald-950/60 dark:text-emerald-200">
                                        Login
                                    </span>
                                @else
                                    <span class="rounded-full border border-slate-300 bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-800 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200">
                                        Logout
                                    </span>
                                @endif
                            </div>
                            <p class="mt-1 font-mono text-xs text-slate-600 dark:text-slate-400">
                                Username: {{ $log->user?->username ?? '-' }} · IP: {{ $log->ip_address ?? '-' }}
                            </p>
                            <p class="mt-1 font-mono text-[11px] tabular-nums text-slate-500 dark:text-slate-400">
                                {{ $log->created_at?->locale('id')->translatedFormat('d F Y, H:i:s') }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 hidden overflow-hidden rounded-xl border border-[#D6E2F5] bg-white md:block dark:border-[#22365A] dark:bg-[#0B1325]">
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left text-sm">
                            <thead>
                                <tr class="border-b border-ws-light-border bg-ws-light-canvas/80 text-xs font-semibold uppercase tracking-wider text-slate-600 dark:border-ws-border dark:bg-ws-surface dark:text-slate-300">
                                    <th scope="col" class="px-4 py-3">Pengguna</th>
                                    <th scope="col" class="px-4 py-3">Aktivitas</th>
                                    <th scope="col" class="px-4 py-3">Alamat IP</th>
                                    <th scope="col" class="px-4 py-3">Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-ws-light-border dark:divide-ws-border">
                                @foreach ($logs as $log)
                                    <tr class="hover:bg-ws-light-hover/60 dark:hover:bg-ws-hover/60">
                                        <td class="px-4 py-3">
                                            <p class="font-semibold text-slate-900 dark:text-slate-100">{{ $log->user?->name ?? 'Pengguna Terhapus' }}</p>
                                            <p class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ $log->user?->username ?? '-' }}</p>
                                        </td>
                                        <td class="px-4 py-3">
                                            @if ($log->action === \App\Models\ActivityLog::ACTION_LOGIN)
                                                <span class="inline-flex rounded-full border border-emerald-600/40 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-900 dark:border-emerald-500/50 dark:bg-emerald-950/60 dark:text-emerald-200">
                                                    Login
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-full border border-slate-300 bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-800 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200">
                                                    Logout
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 font-mono text-xs text-slate-700 dark:text-slate-300">
                                            {{ $log->ip_address ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 font-mono text-xs tabular-nums text-slate-700 dark:text-slate-300">
                                            {{ $log->created_at?->locale('id')->translatedFormat('d F Y, H:i:s') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
