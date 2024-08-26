<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trip_date_prices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trip_date_id');
            $table->unsignedBigInteger('trip_price_category_id');
            $table->string('selling_price')->nullable();
            $table->string('selling_type')->default(\App\Enums\SellingType::PER_PERSON->value);
            $table->string('crossed_price')->nullable();
            $table->boolean('has_group_discount')->default(0);
            $table->timestamps();

            $table->foreign('trip_date_id')->references('id')->on('trip_dates')->cascadeOnDelete();
            $table->foreign('trip_price_category_id')->references('id')->on('trip_price_categories')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_date_prices');
    }
};
