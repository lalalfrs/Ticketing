<?php

use Database\Seeders\ApplicationSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $newSystems = ApplicationSeeder::defaultApplications();
        $newIdsByName = [];

        foreach ($newSystems as $system) {
            $existing = DB::table('applications')->where('name', $system['name'])->first();
            if ($existing) {
                DB::table('applications')
                    ->where('id', $existing->id)
                    ->update([
                        'description' => $system['description'],
                        'updated_at' => $now,
                    ]);
                $newIdsByName[$system['name']] = $existing->id;
            } else {
                $newIdsByName[$system['name']] = DB::table('applications')->insertGetId([
                    'name' => $system['name'],
                    'description' => $system['description'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Remap tickets that pointed to legacy short names before removing legacy defaults.
        $legacyMap = [
            'PMB' => 'Sistem Penerimaan Mahasiswa Baru',
            'SIA' => 'Sistem Informasi Akademik',
            'SIK' => 'Sistem Informasi Keuangan',
        ];

        foreach ($legacyMap as $oldName => $newName) {
            $oldApp = DB::table('applications')->where('name', $oldName)->first();
            if ($oldApp && isset($newIdsByName[$newName])) {
                DB::table('tickets')
                    ->where('application_id', $oldApp->id)
                    ->update([
                        'application_id' => $newIdsByName[$newName],
                        'application_name' => $newName,
                    ]);
            }
        }

        DB::table('applications')
            ->whereIn('name', ['SIA', 'SIK', 'Website Utama', 'PMB', 'DLL'])
            ->delete();
    }

    public function down(): void
    {
        $now = now();
        $newNames = array_column(ApplicationSeeder::defaultApplications(), 'name');

        DB::table('applications')->whereIn('name', $newNames)->delete();

        $legacyDefaults = [
            ['name' => 'SIA', 'description' => 'Sistem Informasi Akademik'],
            ['name' => 'SIK', 'description' => 'Sistem Informasi Keuangan'],
            ['name' => 'Website Utama', 'description' => 'Portal website utama MNC University'],
            ['name' => 'PMB', 'description' => 'Penerimaan Mahasiswa Baru'],
            ['name' => 'DLL', 'description' => 'Aplikasi atau sistem lainnya di luar daftar utama'],
        ];

        foreach ($legacyDefaults as $app) {
            if (! DB::table('applications')->where('name', $app['name'])->exists()) {
                DB::table('applications')->insert([
                    'name' => $app['name'],
                    'description' => $app['description'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
};
