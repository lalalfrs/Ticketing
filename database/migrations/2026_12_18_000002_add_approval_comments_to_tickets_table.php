<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->text('it_head_approval_comment')->nullable()->after('rejection_reason');
            $table->text('dewan_approval_comment')->nullable()->after('it_head_approval_comment');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['it_head_approval_comment', 'dewan_approval_comment']);
        });
    }
};
