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
        Schema::create('custom_payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_code')->unique();
            $table->foreignId("agency_id")->constrained("agencies")->cascadeOnDelete();
            $table->string('payment_flag');
            $table->foreignId('trip_id')->nullable()->constrained('trips')->cascadeOnDelete();
            $table->string('session_id')->nullable();
            $table->string('title')->nullable();
            $table->string('currency')->nullable();
            $table->unsignedDecimal('amount', 11, 0);
            $table->foreignId('payment_gateway_id')->nullable()->constrained('payment_gateways')->cascadeOnDelete();
            $table->text('token')->nullable();
            $table->string('status')->nullable();
            $table->boolean('is_payment_settled')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_payments');
    }
};
