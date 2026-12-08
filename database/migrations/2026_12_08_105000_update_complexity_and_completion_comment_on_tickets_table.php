<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('tickets', 'flexibility') && ! Schema::hasColumn('tickets', 'complexity')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->renameColumn('flexibility', 'complexity');
            });
        }

        DB::table('tickets')
            ->where('complexity', 'fleksible')
            ->update(['complexity' => 'complex']);

        if (! Schema::hasColumn('tickets', 'completion_comment')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->text('completion_comment')->nullable()->after('progress_note');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tickets', 'completion_comment')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->dropColumn('completion_comment');
            });
        }

        if (Schema::hasColumn('tickets', 'complexity') && ! Schema::hasColumn('tickets', 'flexibility')) {
            DB::table('tickets')
                ->where('complexity', 'complex')
                ->update(['complexity' => 'fleksible']);

            Schema::table('tickets', function (Blueprint $table) {
                $table->renameColumn('complexity', 'flexibility');
            });
        }
    }
};
