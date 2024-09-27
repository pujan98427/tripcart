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
        Schema::table("bookings", function (Blueprint $table) {
            $table->unsignedDecimal("subtotal", 11, 2)->change();
            $table->unsignedDecimal("discount", 11, 2)->change();
            $table->unsignedDecimal("amount", 11, 2)->change();
            $table->unsignedDecimal("booking_fee", 11, 2)->change();
            $table->unsignedDecimal("paid_amount", 11, 2)->change();
            $table->unsignedDecimal("deposit_amount", 11, 2)->change();
        });

        Schema::table("bookkeepings", function (Blueprint $table) {
            $table->unsignedDecimal("base_price", 11, 2)->change();
        });

        Schema::table("booking_fees", function (Blueprint $table) {
            $table->unsignedFloat("booking_fee_percentage")->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
