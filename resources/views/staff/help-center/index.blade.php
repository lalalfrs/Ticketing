<x-app-layout title="Pusat Bantuan">
    <x-slot name="header">
        <x-page-banner
            title="Pusat Bantuan"
            subtitle="Panduan penggunaan portal ticketing serta informasi alur penanganan permintaan Anda."
            badge="Karyawan / Staff"
        >
            <x-slot name="actions">
                <a
                    href="{{ route('staff.tickets.create') }}"
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center gap-1.5 rounded-xl bg-amber-500 px-3.5 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                >
                    <span aria-hidden="true">+</span>
                    <span>Buat Ticket Baru</span>
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <section
        aria-labelledby="cara-penggunaan-heading"
        class="rounded-2xl border border-[#C9DAF5] bg-[#EAF1FC] p-5 sm:p-6 dark:border-[#243B64] dark:bg-[#121F38]"
    >
        <h2 id="cara-penggunaan-heading" class="text-base font-semibold text-mnc-navy dark:text-slate-100">
            Cara Menggunakan Portal Ticketing
        </h2>

        <ol class="mt-4 grid grid-cols-1 gap-3.5 md:grid-cols-2">
            <li class="rounded-xl border border-[#D6E2F5] bg-white p-5 dark:border-[#22365A] dark:bg-[#0B1325]">
                <div class="flex items-start gap-3">
                    <span aria-hidden="true" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-mnc-navy font-mono text-xs font-semibold text-white dark:bg-mnc-blue">1</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Buat Permintaan melalui Menu Membuat Ticket</p>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">Buka menu <strong>Membuat Ticket</strong>, pilih kategori permintaan, isi judul, pilih aplikasi terkait melalui kolom pencarian, lalu lengkapi deskripsi kebutuhan Anda.</p>
                    </div>
                </div>
            </li>
            <li class="rounded-xl border border-[#D6E2F5] bg-white p-5 dark:border-[#22365A] dark:bg-[#0B1325]">
                <div class="flex items-start gap-3">
                    <span aria-hidden="true" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-mnc-navy font-mono text-xs font-semibold text-white dark:bg-mnc-blue">2</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Kirim Ticket dan Pantau Status Pengajuan</p>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">Setelah menekan tombol <strong>Kirim Ticket</strong>, ticket otomatis tercatat dengan status <strong>Sedang Diajukan kepada Kepala Staff IT</strong> sebelum diteruskan ke Kepala KSR dan masuk tahap pengerjaan (<em>In Progress</em>).</p>
                    </div>
                </div>
            </li>
            <li class="rounded-xl border border-[#D6E2F5] bg-white p-5 dark:border-[#22365A] dark:bg-[#0B1325]">
                <div class="flex items-start gap-3">
                    <span aria-hidden="true" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-mnc-navy font-mono text-xs font-semibold text-white dark:bg-mnc-blue">3</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Pantau Notifikasi dan History Ticket Tracker</p>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">Buka <strong>Manajemen Notifikasi</strong> untuk membaca seluruh notifikasi terbaru. Seluruh ticket yang pernah Anda buat tercatat permanen di menu <strong>History Ticket</strong> sekaligus berfungsi sebagai pelacak tahap progres (Ticket Tracker).</p>
                    </div>
                </div>
            </li>
            <li class="rounded-xl border border-[#D6E2F5] bg-white p-5 dark:border-[#22365A] dark:bg-[#0B1325]">
                <div class="flex items-start gap-3">
                    <span aria-hidden="true" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-mnc-navy font-mono text-xs font-semibold text-white dark:bg-mnc-blue">4</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Kelola Keamanan Kata Sandi pada Menu Akun</p>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">Gunakan menu <strong>Akun</strong> untuk memperbarui kata sandi akun Anda secara berkala.</p>
                    </div>
                </div>
            </li>
        </ol>
    </section>
</x-app-layout>
