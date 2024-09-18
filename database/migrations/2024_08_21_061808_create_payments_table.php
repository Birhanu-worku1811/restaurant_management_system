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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('waiter_id');
            $table->foreign('waiter_id')->references('id')->on('employees');
            $table->decimal('cash');
            $table->decimal('bank');
            $table->decimal('outcome');
            $table->decimal('unpaid');
            $table->decimal('returned');
            $table->date('date');
            $table->timestamps();


            // Drop the existing foreign key constraint
            $table->dropForeign(['waiter_id']);

            // Add the new foreign key constraint with onDelete cascade
            $table->foreign('waiter_id')->references('id')->on('employees')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};



