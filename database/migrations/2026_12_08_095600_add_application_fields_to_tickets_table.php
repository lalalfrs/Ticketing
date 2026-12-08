<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('application_id')
                ->nullable()
                ->after('title')
                ->constrained('applications')
                ->nullOnDelete();
            $table->string('application_name', 100)
                ->nullable()
                ->after('application_id');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropConstrainedForeignId('application_id');
            $table->dropColumn('application_name');
        });
    }
};
