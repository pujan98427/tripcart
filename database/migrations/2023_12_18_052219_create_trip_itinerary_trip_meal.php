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
        Schema::create('trip_itinerary_trip_meal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('itinerary_id')->constrained('trip_itineraries')->cascadeOnDelete();
            $table->foreignId('meal_id')->constrained('trip_meals')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_itinerary_trip_meal');
    }
};
