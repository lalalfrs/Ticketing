<?php

namespace Database\Seeders;

use App\Models\Application;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    /**
     * @return list<array{name: string, description: string}>
     */
    public static function defaultApplications(): array
    {
        return [
            [
                'name' => 'Sistem Penerimaan Mahasiswa Baru',
                'description' => 'PMB, pendaftaran dan seleksi mahasiswa baru',
            ],
            [
                'name' => 'Sistem Informasi Akademik',
                'description' => 'SIA, pengelolaan perkuliahan, KRS, dan nilai akademik',
            ],
            [
                'name' => 'Sistem Informasi HRIS',
                'description' => 'HRIS, pengelolaan data kepegawaian dan SDM',
            ],
            [
                'name' => 'Sistem Informasi Keuangan',
                'description' => 'SIK, pengelolaan tagihan, pembayaran, dan keuangan',
            ],
            [
                'name' => 'Sistem Informasi Task Management',
                'description' => 'Pengelolaan tugas, proyek, dan tindak lanjut pekerjaan',
            ],
            [
                'name' => 'Sistem Informasi Kedosenan Terpadu',
                'description' => 'Layanan administrasi, BKD, dan aktivitas dosen',
            ],
            [
                'name' => 'Sistem Informasi Kemahasiswaan & Alumni',
                'description' => 'Kegiatan kemahasiswaan, beasiswa, dan jaringan alumni',
            ],
            [
                'name' => 'Sistem Informasi Kemitraan',
                'description' => 'Pengelolaan kerja sama institusi dan mitra industri',
            ],
            [
                'name' => 'Sistem Informasi Penjaminan Mutu',
                'description' => 'SPMI, audit mutu internal, dan akreditasi',
            ],
            [
                'name' => 'Sistem Informasi Riset & Inovasi',
                'description' => 'LPPM, penelitian, pengabdian, dan inovasi kampus',
            ],
            [
                'name' => 'Sistem MNCU Press',
                'description' => 'Penerbitan buku, jurnal, dan publikasi MNC University',
            ],
            [
                'name' => 'Sistem Job Match',
                'description' => 'Pusat karir, lowongan kerja, dan penyaluran lulusan',
            ],
        ];
    }

    public function run(): void
    {
        foreach (self::defaultApplications() as $app) {
            Application::updateOrCreate(
                ['name' => $app['name']],
                ['description' => $app['description']]
            );
        }
    }
}
