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
        Schema::create('altitude_chart_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained('agencies');
            $table->boolean('is_enabled')->default(false);
            $table->string('title')->nullable();
            $table->string('description')->nullable();
            $table->string('position')->default('above-itinerary')->comment('above-itinerary, below-itinerary');
            $table->string('altitude_unit')->default('feet')->comment('meter or feet');
            $table->string('theme_color')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('altitude_chart_configs');
    }
};
