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
        Schema::create('agency_currency_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->foreignId('currency_id')->constrained()->onDelete('cascade');
            $table->string('display_format')->nullable();
            $table->string('decimal_separator')->nullable();
            $table->string('thousand_separator')->nullable();
            $table->boolean('display_currency_switcher')->nullable();
            $table->boolean('sticky_switcher')->nullable();
            $table->string('exchange_provider_id')->nullable();
            $table->string('decimal')->nullable();
            $table->string('decimal_round')->nullable();
            $table->boolean('geolocation')->nullable();
            $table->boolean('auto_update_rate')->nullable();
            $table->string('last_updated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agency_currency_settings');
    }
};
