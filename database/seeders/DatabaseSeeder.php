<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user (login uses plain password comparison)
        if (DB::table('users')->where('username', 'admin')->doesntExist()) {
            DB::table('users')->insert([
                'name' => 'Admin',
                'username' => 'admin',
                'email' => 'admin@localhost',
                'password' => '2016@2024Res',
                'employee_password' => '123456', // password for landing-page WAITER/KITCHEN/BARESTA modal
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);
    }
}
