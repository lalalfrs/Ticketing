<x-app-layout title="Activity Logs">
    <x-slot name="header">
        <div class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:p-8 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 border-b-2 border-primary pb-5 sm:flex-row sm:items-center sm:justify-between dark:border-sky-400">
                <div class="space-y-1.5">
                    <h1 class="text-xl font-semibold tracking-tight text-primary sm:text-2xl lg:text-[28px] dark:text-white">
                        Activity Logs
                    </h1>
                    <p class="text-sm text-ink-secondary md:text-base dark:text-slate-300">
                        Pilih aktivitas yang ingin dilihat: progres tiket, aktivitas login dan logout user, atau history ticket.
                    </p>
                </div>

                <a
                    href="{{ route('dashboard') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md border border-slate-500 bg-white px-4 py-2 text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-400 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700"
                >
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 lg:space-y-8">
        {{-- Pilih aktivitas yang ingin dilihat (3 exact branches from flowchart) --}}
        <section aria-labelledby="pilih-aktivitas-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 id="pilih-aktivitas-heading" class="text-base font-semibold text-ink lg:text-lg dark:text-white">
                Pilih Aktivitas yang Ingin Dilihat
            </h2>

            <div class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-3">
                <a
                    href="{{ route('admin.tickets.tracking') }}"
                    class="btn-interactive flex min-h-[56px] flex-col justify-center rounded-md border border-slate-400 bg-subtle px-4 py-3 hover:border-primary hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-600 dark:bg-slate-800 dark:hover:border-sky-400 dark:hover:bg-slate-700"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Progres Tiket</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Lihat semua progres tiket yang ada</span>
                </a>

                <div
                    aria-current="page"
                    class="flex min-h-[56px] flex-col justify-center rounded-md border-2 border-primary bg-primary-soft px-4 py-3 dark:border-sky-400 dark:bg-slate-800"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">Aktivitas Login &amp; Logout User</span>
                    <span class="mt-0.5 text-xs text-ink-secondary dark:text-slate-300">Sedang ditampilkan di bawah</span>
                </div>

                <a
                    href="{{ route('admin.tickets.history') }}"
                    class="btn-interactive flex min-h-[56px] flex-col justify-center rounded-md border border-slate-400 bg-subtle px-4 py-3 hover:border-primary hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-600 dark:bg-slate-800 dark:hover:border-sky-400 dark:hover:bg-slate-700"
                >
                    <span class="text-sm font-semibold text-primary dark:text-sky-300">History Ticket</span>
                    <span class="mt-0.5 text-xs text-slate-600 dark:text-slate-300">Lihat seluruh tiket yang pernah dibuat</span>
                </a>
            </div>
        </section>

        {{-- Aktivitas login dan logout user --}}
        <section aria-labelledby="log-auth-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="log-auth-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Aktivitas Login dan Logout User
                </h2>
            </div>

            @if ($logs->isEmpty())
                <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                    <p class="text-sm font-medium text-ink dark:text-slate-100">
                        Belum ada catatan aktivitas login atau logout user.
                    </p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                        Setiap kali pengguna masuk atau keluar dari portal, catatan akan tersimpan di sini.
                    </p>
                </div>
            @else
                <div class="mt-5 space-y-3 md:hidden">
                    @foreach ($logs as $log)
                        <div class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-semibold text-ink dark:text-white">
                                    {{ $log->user?->name ?? 'Pengguna Terhapus' }}
                                </p>
                                @if ($log->action === \App\Models\ActivityLog::ACTION_LOGIN)
                                    <span class="rounded-sm border border-emerald-600/50 bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                                        Login
                                    </span>
                                @else
                                    <span class="rounded-sm border border-slate-400 bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-800 dark:border-slate-500 dark:bg-slate-700 dark:text-slate-100">
                                        Logout
                                    </span>
                                @endif
                            </div>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                                Username: {{ $log->user?->username ?? '-' }} · IP: {{ $log->ip_address ?? '-' }}
                            </p>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                                {{ $log->created_at?->locale('id')->translatedFormat('d F Y, H:i:s') }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 hidden overflow-x-auto md:block">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-b border-line text-xs font-semibold uppercase text-slate-600 dark:border-slate-700 dark:text-slate-300">
                                <th scope="col" class="py-3 pr-4">Pengguna</th>
                                <th scope="col" class="px-4 py-3">Aktivitas</th>
                                <th scope="col" class="px-4 py-3">Alamat IP</th>
                                <th scope="col" class="py-3 pl-4">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line dark:divide-slate-800">
                            @foreach ($logs as $log)
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <p class="font-medium text-ink dark:text-white">{{ $log->user?->name ?? 'Pengguna Terhapus' }}</p>
                                        <p class="text-xs text-slate-600 dark:text-slate-300">{{ $log->user?->username ?? '-' }}</p>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if ($log->action === \App\Models\ActivityLog::ACTION_LOGIN)
                                            <span class="inline-flex rounded-sm border border-emerald-600/50 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                                                Login
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-sm border border-slate-400 bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-800 dark:border-slate-500 dark:bg-slate-700 dark:text-slate-100">
                                                Logout
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-ink-secondary dark:text-slate-300">
                                        {{ $log->ip_address ?? '-' }}
                                    </td>
                                    <td class="py-3.5 pl-4 text-ink-secondary dark:text-slate-300">
                                        {{ $log->created_at?->locale('id')->translatedFormat('d F Y, H:i:s') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
