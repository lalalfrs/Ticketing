<x-app-layout title="Pusat Bantuan">
    <x-slot name="header">
        <div class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 lg:p-8 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 border-b-2 border-primary pb-5 sm:flex-row sm:items-center sm:justify-between dark:border-sky-400">
                <div class="space-y-1.5">
                    <h1 class="text-xl font-semibold tracking-tight text-primary sm:text-2xl lg:text-[28px] dark:text-white">
                        Pusat Bantuan
                    </h1>
                    <p class="text-sm text-ink-secondary md:text-base dark:text-slate-300">
                        Panduan cara menggunakan fitur portal ticketing dan informasi alur penanganan permintaan Anda.
                    </p>
                </div>

                <a
                    href="{{ route('staff.tickets.create') }}"
                    class="btn-interactive inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-sky-400 dark:text-slate-950 dark:hover:bg-sky-300"
                >
                    Buat Tiket Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section aria-labelledby="cara-penggunaan-heading" class="rounded-lg border border-line bg-white p-5 shadow-sm md:p-7 dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-line pb-4 dark:border-slate-800">
                <h2 id="cara-penggunaan-heading" class="text-lg font-semibold text-ink lg:text-xl dark:text-white">
                    Cara Menggunakan Portal Ticketing
                </h2>
            </div>

            <ol class="mt-5 space-y-4 text-sm leading-relaxed text-ink-secondary dark:text-slate-300">
                <li class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                    <p class="font-semibold text-ink dark:text-white">1. Pilih Layanan melalui Service Katalog atau langsung ke Membuat Tiket</p>
                    <p class="mt-1">Buka menu <strong>Service Katalog</strong> untuk memilih kategori layanan yang tersedia, atau langsung buka menu <strong>Membuat Tiket</strong> untuk mengisi judul dan deskripsi permintaan Anda.</p>
                </li>
                <li class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                    <p class="font-semibold text-ink dark:text-white">2. Kirim Tiket dan Tunggu Approval Kepala Staff IT</p>
                    <p class="mt-1">Setelah menekan tombol <strong>Submit Tiket</strong>, tiket otomatis tercatat dengan status <strong>Menunggu Approval Kepala Staff IT</strong> sebelum masuk ke tahap pengerjaan (<em>In Progress</em>).</p>
                </li>
                <li class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                    <p class="font-semibold text-ink dark:text-white">3. Pantau Notifikasi dan History Ticket Pribadi</p>
                    <p class="mt-1">Buka <strong>Manajemen Notifikasi</strong> untuk membaca seluruh notifikasi terbaru. Tiket pribadi yang telah selesai dikerjakan akan tampil di menu <strong>History Ticket</strong> dan dapat dihapus dengan konfirmasi.</p>
                </li>
                <li class="rounded-md border border-line bg-subtle p-4 dark:border-slate-700 dark:bg-slate-800/70">
                    <p class="font-semibold text-ink dark:text-white">4. Kelola Keamanan Password pada Menu Akun</p>
                    <p class="mt-1">Gunakan menu <strong>Akun</strong> untuk memperbarui kata sandi akun Anda secara berkala.</p>
                </li>
            </ol>
        </section>
    </div>
</x-app-layout>
