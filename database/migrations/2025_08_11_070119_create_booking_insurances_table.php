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
        Schema::create('booking_insurances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->integer('traveler_count')->default(1); // Number of travelers covered by the insurance
            $table->enum('insurance_type', ['predefined', 'affiliate_link'])->comment('Type of insurance for the booking, either predefined or affiliate link');
            $table->foreignId('travel_insurance_plan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('insurance_plan_name')->nullable();
            $table->decimal('insurance_price', 10, 2)->nullable();
            $table->decimal('insurance_price_per_traveler', 10, 2)->nullable()->comment('Price of insurance per traveler');
            $table->decimal('insurance_total', 10, 2)->nullable()->comment('Total insurance cost for all travelers');
            $table->enum("pricing_type", ['fixed', 'percentage'])->default('fixed')->nullable();
            $table->text('insurance_link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_insurances');
    }
};
