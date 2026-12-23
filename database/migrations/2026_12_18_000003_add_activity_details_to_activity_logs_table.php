<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('action', 50)->change();
            $table->string('method', 10)->nullable()->after('action');
            $table->string('route_name', 120)->nullable()->after('method')->index();
            $table->string('path', 255)->nullable()->after('route_name');
            $table->text('description')->nullable()->after('path');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex(['route_name']);
            $table->dropColumn(['method', 'route_name', 'path', 'description']);
        });
    }
};
