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
        Schema::create('custom_booking_travelers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_booking_id')->constrained('custom_bookings')->onDelete('cascade');
            $table->string('honorific')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email', 50);
            $table->string('phone_number')->nullable();
            $table->string('nationality')->nullable();
            $table->longText('notes')->nullable();
            $table->boolean('is_lead_traveler')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_booking_travelers');
    }
};
