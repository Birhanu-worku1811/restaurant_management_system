<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('employees')->where('role', 'baresta')->update(['role' => 'barman']);
        DB::statement("ALTER TABLE employees MODIFY COLUMN role ENUM('waiter', 'barman', 'chef', 'butcher') NOT NULL");
    }

    public function down(): void
    {
        DB::table('employees')->where('role', 'butcher')->update(['role' => 'chef']);
        DB::table('employees')->where('role', 'barman')->update(['role' => 'baresta']);
        DB::statement("ALTER TABLE employees MODIFY COLUMN role ENUM('waiter', 'baresta', 'chef') NOT NULL");
    }
};
