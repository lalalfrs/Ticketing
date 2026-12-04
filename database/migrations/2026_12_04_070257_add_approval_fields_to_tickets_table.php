<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->text('rejection_reason')->nullable()->after('progress_note');
            $table->timestamp('it_head_decided_at')->nullable()->after('rejection_reason');
            $table->timestamp('dewan_approved_at')->nullable()->after('it_head_decided_at');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['rejection_reason', 'it_head_decided_at', 'dewan_approved_at']);
        });
    }
};
