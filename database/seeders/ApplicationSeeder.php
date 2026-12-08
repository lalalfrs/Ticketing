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
                'name' => 'SIA',
                'description' => 'Sistem Informasi Akademik',
            ],
            [
                'name' => 'SIK',
                'description' => 'Sistem Informasi Keuangan',
            ],
            [
                'name' => 'Website Utama',
                'description' => 'Portal website utama MNC University',
            ],
            [
                'name' => 'PMB',
                'description' => 'Penerimaan Mahasiswa Baru',
            ],
            [
                'name' => 'DLL',
                'description' => 'Aplikasi atau sistem lainnya di luar daftar utama',
            ],
        ];
    }

    public function run(): void
    {
        foreach (self::defaultApplications() as $app) {
            Application::firstOrCreate(
                ['name' => $app['name']],
                ['description' => $app['description']]
            );
        }
    }
}
