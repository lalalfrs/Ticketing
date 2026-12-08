{{-- Sidebar navigation links for Dewan (Kepala KSR) --}}
<a
    href="{{ route('dewan.tickets.index') }}"
    aria-label="Manajemen Ticket"
    title="Manajemen Ticket"
    @if (request()->routeIs('dewan.tickets.*')) aria-current="page" @endif
    class="btn-interactive flex min-h-[46px] w-full items-center gap-4 px-5 text-left text-[15px] lg:min-h-[52px] lg:px-7 lg:text-[17px] {{ request()->routeIs('dewan.tickets.*') ? 'border-l-[3px] border-primary bg-[#EEF2FF] font-medium text-primary dark:border-sky-400 dark:bg-slate-800 dark:text-sky-300' : 'text-ink hover:bg-[#F3F4F6] dark:text-slate-100 dark:hover:bg-slate-800/70' }}"
>
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-sm bg-sky-50 text-sky-800 dark:bg-slate-800 dark:text-sky-300">
        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v3a2 2 0 100 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 100-4V7z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8" />
        </svg>
    </span>
    <span x-show="sidebarOpen" class="flex-1 truncate">Manajemen Ticket</span>
</a>

<a
    href="{{ route('dewan.approvals.index') }}"
    aria-label="Persetujuan Permintaan"
    title="Persetujuan Permintaan"
    @if (request()->routeIs('dewan.approvals.*')) aria-current="page" @endif
    class="btn-interactive flex min-h-[46px] w-full items-center gap-4 px-5 text-left text-[15px] lg:min-h-[52px] lg:px-7 lg:text-[17px] {{ request()->routeIs('dewan.approvals.*') ? 'border-l-[3px] border-primary bg-[#EEF2FF] font-medium text-primary dark:border-sky-400 dark:bg-slate-800 dark:text-sky-300' : 'text-ink hover:bg-[#F3F4F6] dark:text-slate-100 dark:hover:bg-slate-800/70' }}"
>
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-sm bg-emerald-50 text-emerald-800 dark:bg-slate-800 dark:text-emerald-300">
        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
        </svg>
    </span>
    <span x-show="sidebarOpen" class="flex-1 truncate">Persetujuan Permintaan</span>
</a>

<a
    href="{{ route('dewan.history.index') }}"
    aria-label="History Ticket"
    title="History Ticket"
    @if (request()->routeIs('dewan.history.*')) aria-current="page" @endif
    class="btn-interactive flex min-h-[46px] w-full items-center gap-4 px-5 text-left text-[15px] lg:min-h-[52px] lg:px-7 lg:text-[17px] {{ request()->routeIs('dewan.history.*') ? 'border-l-[3px] border-primary bg-[#EEF2FF] font-medium text-primary dark:border-sky-400 dark:bg-slate-800 dark:text-sky-300' : 'text-ink hover:bg-[#F3F4F6] dark:text-slate-100 dark:hover:bg-slate-800/70' }}"
>
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-sm bg-teal-50 text-teal-800 dark:bg-slate-800 dark:text-teal-300">
        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.05 11a9 9 0 111.45 5.45M3 16v-5h5" />
        </svg>
    </span>
    <span x-show="sidebarOpen" class="flex-1 truncate">History Ticket</span>
</a>

<a
    href="{{ route('dewan.notifications.index') }}"
    aria-label="Manajemen Notifikasi"
    title="Manajemen Notifikasi"
    @if (request()->routeIs('dewan.notifications.*')) aria-current="page" @endif
    class="btn-interactive flex min-h-[46px] w-full items-center gap-4 px-5 text-left text-[15px] lg:min-h-[52px] lg:px-7 lg:text-[17px] {{ request()->routeIs('dewan.notifications.*') ? 'border-l-[3px] border-primary bg-[#EEF2FF] font-medium text-primary dark:border-sky-400 dark:bg-slate-800 dark:text-sky-300' : 'text-ink hover:bg-[#F3F4F6] dark:text-slate-100 dark:hover:bg-slate-800/70' }}"
>
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-sm bg-orange-50 text-orange-800 dark:bg-slate-800 dark:text-orange-300">
        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
    </span>
    <span x-show="sidebarOpen" class="flex-1 truncate">Manajemen Notifikasi</span>
</a>
