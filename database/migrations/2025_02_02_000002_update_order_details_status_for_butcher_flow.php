<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add new enum values: pending stays for bar/drinks; add pending_butcher, pending_kitchen
        DB::statement("ALTER TABLE order_details MODIFY COLUMN status ENUM('pending', 'pending_butcher', 'pending_kitchen', 'completed', 'cancelled') DEFAULT 'pending'");

        // Migrate existing: food items pending -> pending_kitchen, drink items stay pending (bar)
        DB::statement("
            UPDATE order_details od
            JOIN foods f ON od.food_id = f.id
            JOIN categories c ON f.category_id = c.id
            SET od.status = 'pending_kitchen'
            WHERE od.status = 'pending' AND c.name = 'food'
        ");
    }

    public function down(): void
    {
        DB::statement("
            UPDATE order_details SET status = 'pending' WHERE status IN ('pending_butcher', 'pending_kitchen')
        ");
        DB::statement("ALTER TABLE order_details MODIFY COLUMN status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending'");
    }
};
