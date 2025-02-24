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
            $table->string('provider_url');
            $table->string('api_key');
            $table->json('exchange_rate');
            $table->string('base_currency');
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
