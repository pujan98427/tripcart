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
        Schema::create('payment_plans', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('description');
            $table->string('currency')->comment('Currency type ex. npr, usd');
            $table->string('monthly_stripe_string')->unique();
            $table->string('monthly_charge');
            $table->string('monthly_price_key')->comment('Amount in subunit');
            $table->string('annual_stripe_string')->unique();
            $table->string('annual_charge');
            $table->string('annual_price_key')->comment('Amount in subunit');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_plans');
    }
};
