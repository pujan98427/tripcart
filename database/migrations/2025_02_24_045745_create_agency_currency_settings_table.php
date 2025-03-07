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
            $table->foreignId('exchange_provider_id')->nullable()->constrained('currency_exchange_providers')->onDelete('set null');
            $table->text('currency_exchange_provider_api_key')->nullable();
            $table->json('exchange_rate')->nullable();
            $table->string('base_currency')->nullable();
            $table->string('display_format', 100)->default('{currency_code} {currency_symbol}{amount}');
            $table->string('decimal_separator', 5)->default('.');
            $table->string('thousand_separator', 5)->default(',');
            $table->boolean('display_currency_switcher')->default(false);
            $table->boolean('sticky_switcher')->default(false);
            $table->string('decimal')->default(2);
            $table->boolean('decimal_round')->default(false);
            $table->boolean('geolocation')->default(false);
            $table->boolean('auto_update_rate')->default(false);
            $table->datetime('last_updated_at')->nullable();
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
