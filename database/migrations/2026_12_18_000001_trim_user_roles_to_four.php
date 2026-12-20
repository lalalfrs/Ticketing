<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Remove the legacy demo 'user' account and migrate any other legacy 'user' role accounts to 'staff'.
        DB::table('users')
            ->where('email', 'user@ticketing.test')
            ->where('username', 'user')
            ->delete();

        DB::table('users')
            ->whereNotIn('role', ['admin', 'staff', 'head_of_it', 'dewan'])
            ->orWhereNull('role')
            ->update(['role' => 'staff']);
    }

    public function down(): void
    {
        // Irreversible data cleanup of legacy 'user' role.
    }
};
