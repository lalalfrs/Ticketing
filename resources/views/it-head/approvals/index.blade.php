<x-app-layout title="Persetujuan Permintaan">
    <x-slot name="header">
        <x-page-banner
            title="Persetujuan Permintaan"
            subtitle="Tentukan persetujuan tiket dengan menetapkan waktu estimasi, urgensi, dan fleksibilitas, atau tolak dengan alasan."
            badge="Kepala Staff IT"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('it-head.tickets.index') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                >
                    Lihat Manajemen Tiket
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    @if (session('status'))
        <div
            role="status"
            aria-live="polite"
            class="mb-6 rounded-md border border-emerald-600 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-200"
        >
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div
            role="alert"
            class="mb-6 rounded-md border border-rose-600 bg-rose-50 p-4 text-sm font-medium text-rose-900 dark:border-rose-400 dark:bg-rose-950/60 dark:text-rose-200"
        >
            {{ $errors->first() }}
        </div>
    @endif

    <section aria-labelledby="permintaan-persetujuan-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-line pb-4 dark:border-slate-800">
            <h2 id="permintaan-persetujuan-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                Daftar Permintaan Menunggu Persetujuan Kepala Staff IT
            </h2>
        </div>

        @if ($pendingTickets->isEmpty())
            <div class="mt-5 rounded-md border border-line bg-subtle p-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                <p class="text-sm font-medium text-ink dark:text-slate-100">
                    Tidak ada permintaan tiket yang menunggu persetujuan saat ini.
                </p>
            </div>
        @else
            <div class="mt-5 space-y-6">
                @foreach ($pendingTickets as $ticket)
                    <article class="rounded-md border border-line bg-subtle p-4 md:p-6 dark:border-slate-700 dark:bg-slate-800/70">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold text-primary dark:text-sky-300">
                                    {{ $ticket->ticket_code }}
                                </span>
                                @if ($ticket->service_category)
                                    <span class="rounded-sm border border-primary/30 bg-primary-soft px-2 py-0.5 text-xs font-medium text-primary dark:border-sky-400/40 dark:bg-slate-700 dark:text-sky-300">
                                        {{ $ticket->service_category }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="break-words text-base font-semibold text-ink md:text-lg dark:text-white">
                                {{ $ticket->title }}
                            </h3>

                            <p class="text-xs text-slate-600 dark:text-slate-300">
                                Pemohon: {{ $ticket->user?->name ?? 'Tidak tercatat' }} · Diajukan {{ $ticket->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                            </p>

                            @if ($ticket->description)
                                <p class="pt-1 text-sm leading-relaxed text-ink-secondary dark:text-slate-200">
                                    {{ $ticket->description }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-5 border-t border-line pt-5 lg:grid-cols-12 dark:border-slate-700">
                            {{-- Ya: Disetujui kepala staff IT -> Estimasi + Urgensi + Fleksibilitas -> Lanjut KSR --}}
                            <form
                                method="POST"
                                action="{{ route('it-head.approvals.approve', $ticket) }}"
                                class="space-y-4 rounded-md border border-line bg-white p-4 lg:col-span-7 dark:border-slate-700 dark:bg-slate-900"
                            >
                                @csrf
                                @method('PATCH')

                                <p class="text-sm font-semibold text-emerald-800 dark:text-emerald-300">
                                    Ya, Setujui Permintaan (Lanjut ke Persetujuan Kepala KSR)
                                </p>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                    <div>
                                        <label for="estimated_duration_{{ $ticket->id }}" class="block text-xs font-semibold text-ink dark:text-slate-200">
                                            Waktu Estimasi Pengerjaan
                                        </label>
                                        <input
                                            id="estimated_duration_{{ $ticket->id }}"
                                            name="estimated_duration"
                                            type="text"
                                            required
                                            placeholder="Contoh: 2 hari kerja"
                                            class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3 py-2 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label for="urgency_{{ $ticket->id }}" class="block text-xs font-semibold text-ink dark:text-slate-200">
                                            Status Urgensi
                                        </label>
                                        <select
                                            id="urgency_{{ $ticket->id }}"
                                            name="urgency"
                                            required
                                            class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3 py-2 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white"
                                        >
                                            <option value="">Pilih urgensi...</option>
                                            <option value="{{ \App\Models\Ticket::URGENCY_URGEN }}">Urgen</option>
                                            <option value="{{ \App\Models\Ticket::URGENCY_NON_URGEN }}">Non Urgen</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="flexibility_{{ $ticket->id }}" class="block text-xs font-semibold text-ink dark:text-slate-200">
                                            Tingkat Fleksibilitas
                                        </label>
                                        <select
                                            id="flexibility_{{ $ticket->id }}"
                                            name="flexibility"
                                            required
                                            class="mt-1.5 block min-h-[44px] w-full rounded-sm border border-slate-500 bg-white px-3 py-2 text-sm text-ink shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary dark:border-slate-400 dark:bg-slate-950 dark:text-white"
                                        >
                                            <option value="">Pilih fleksibilitas...</option>
                                            <option value="{{ \App\Models\Ticket::FLEXIBILITY_EASY }}">Easy</option>
                                            <option value="{{ \App\Models\Ticket::FLEXIBILITY_MEDIUM }}">Medium</option>
                                            <option value="{{ \App\Models\Ticket::FLEXIBILITY_FLEKSIBLE }}">Fleksible</option>
                                        </select>
                                    </div>
                                </div>

                                <button
                                    type="submit"
                                    class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:bg-emerald-400 dark:text-slate-950 dark:hover:bg-emerald-300"
                                >
                                    Tetapkan &amp; Lanjut ke Kepala KSR
                                </button>
                            </form>

                            {{-- Tidak: Input alasan menolak -> Tiket rejected by kepala staff IT --}}
                            <form
                                method="POST"
                                action="{{ route('it-head.approvals.reject', $ticket) }}"
                                class="flex flex-col justify-between space-y-4 rounded-md border border-line bg-white p-4 lg:col-span-5 dark:border-slate-700 dark:bg-slate-900"
                            >
                                @csrf
                                @method('PATCH')

                                <div class="space-y-3">
                                    <p class="text-sm font-semibold text-rose-800 dark:text-rose-300">
                                        Tidak, Tolak Permintaan
                                    </p>

                                    <div>
                                        <label for="approval_reject_reason_{{ $ticket->id }}" class="block text-xs font-semibold text-ink dark:text-slate-200">
                                            Alasan Penolakan
                                        </label>
                                        <textarea
                                            id="approval_reject_reason_{{ $ticket->id }}"
                                            name="rejection_reason"
                                            rows="2"
                                            required
                                            placeholder="Input alasan menolak permintaan ini..."
                                            class="mt-1.5 block w-full rounded-sm border border-slate-500 bg-white px-3 py-2 text-sm text-ink shadow-sm focus:border-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-700 dark:border-slate-400 dark:bg-slate-950 dark:text-white"
                                        ></textarea>
                                    </div>
                                </div>

                                <button
                                    type="submit"
                                    class="btn-interactive inline-flex min-h-[44px] items-center justify-center rounded-md bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-700 dark:bg-rose-500 dark:text-slate-950 dark:hover:bg-rose-400"
                                >
                                    Tolak (Rejected by Kepala Staff IT)
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
