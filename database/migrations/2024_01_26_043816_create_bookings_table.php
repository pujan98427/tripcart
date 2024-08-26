<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** This is dummy table only for payment gateway test. Needs to recreate again for real booking */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('trip_id')->constrained('trips')->cascadeOnDelete();
            $table->string('session_id')->nullable();
            $table->string('slug')->unique();
            $table->unsignedDecimal('subtotal', 11, 0);
            $table->unsignedDecimal('discount', 11, 0);
            $table->unsignedDecimal('amount', 11, 0);
            $table->unsignedDecimal('paid_amount', 11, 0);
            $table->dateTime('starts_at');
            $table->boolean('is_payment_settled');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
