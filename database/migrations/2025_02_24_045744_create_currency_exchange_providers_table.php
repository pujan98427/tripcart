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
        Schema::create('currency_exchange_providers', function (Blueprint $table) {
            $table->id();
            $table->string('provider_name');
            $table->string('provider_url')->nullable();
            $table->string('api_key')->nullable();
            $table->json('exchange_rate')->nullable();
            $table->string('base_currency')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currency_exchange_providers');
    }
};
