<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });

        $now = now();
        $defaults = [
            [
                'name' => 'SIA',
                'description' => 'Sistem Informasi Akademik',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'SIK',
                'description' => 'Sistem Informasi Keuangan',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Website Utama',
                'description' => 'Portal website utama MNC University',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'PMB',
                'description' => 'Penerimaan Mahasiswa Baru',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'DLL',
                'description' => 'Aplikasi atau sistem lainnya di luar daftar utama',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('applications')->insert($defaults);
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
