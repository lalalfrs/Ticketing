<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ticket_notifications', function (Blueprint $table) {
            $table->foreignId('recipient_id')->nullable()->after('sent_by')->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_notifications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('recipient_id');
        });
    }
};
