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
                    class="btn-interactive inline-flex min-h-[38px] shrink-0 items-center justify-center rounded-ws-md bg-amber-500 px-3.5 py-2 text-xs font-semibold text-zinc-950 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                >
                    + Buat Ticket Baru
                </a>
            </x-slot>
        </x-page-banner>
    </x-slot>

    <div class="space-y-6">
        <section aria-labelledby="cara-penggunaan-heading" class="overflow-hidden rounded-ws-lg border border-ws-light-border bg-white dark:border-ws-border dark:bg-ws-surface">
            <div class="border-b border-ws-light-border px-5 py-3.5 dark:border-ws-border">
                <h2 id="cara-penggunaan-heading" class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    Cara Menggunakan Portal Ticketing
                </h2>
            </div>

            <ol class="divide-y divide-ws-light-border text-sm leading-relaxed text-slate-600 dark:divide-ws-border dark:text-slate-300">
                <li class="px-5 py-4">
                    <p class="font-semibold text-slate-900 dark:text-slate-100">1. Buat Permintaan melalui Menu Membuat Ticket</p>
                    <p class="mt-1">Buka menu <strong>Membuat Ticket</strong>, pilih kategori permintaan, isi judul, pilih aplikasi terkait melalui kolom pencarian, lalu lengkapi deskripsi kebutuhan Anda.</p>
                </li>
                <li class="px-5 py-4">
                    <p class="font-semibold text-slate-900 dark:text-slate-100">2. Kirim Ticket dan Pantau Status Pengajuan</p>
                    <p class="mt-1">Setelah menekan tombol <strong>Kirim Ticket</strong>, ticket otomatis tercatat dengan status <strong>Sedang Diajukan kepada Kepala Staff IT</strong> sebelum diteruskan ke Kepala KSR dan masuk tahap pengerjaan (<em>In Progress</em>).</p>
                </li>
                <li class="px-5 py-4">
                    <p class="font-semibold text-slate-900 dark:text-slate-100">3. Pantau Notifikasi dan History Ticket Pribadi</p>
                    <p class="mt-1">Buka <strong>Manajemen Notifikasi</strong> untuk membaca seluruh notifikasi terbaru. Ticket pribadi yang telah selesai dikerjakan akan tampil di menu <strong>History Ticket</strong> dan dapat dihapus dengan konfirmasi.</p>
                </li>
                <li class="px-5 py-4">
                    <p class="font-semibold text-slate-900 dark:text-slate-100">4. Kelola Keamanan Kata Sandi pada Menu Akun</p>
                    <p class="mt-1">Gunakan menu <strong>Akun</strong> untuk memperbarui kata sandi akun Anda secara berkala.</p>
                </li>
            </ol>
        </section>
    </div>
</x-app-layout>
