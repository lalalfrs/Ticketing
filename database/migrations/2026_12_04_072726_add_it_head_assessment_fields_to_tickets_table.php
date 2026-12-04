<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('estimated_duration', 100)->nullable()->after('progress_note');
            $table->string('urgency', 20)->nullable()->after('estimated_duration');
            $table->string('flexibility', 20)->nullable()->after('urgency');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['estimated_duration', 'urgency', 'flexibility']);
        });
    }
};
