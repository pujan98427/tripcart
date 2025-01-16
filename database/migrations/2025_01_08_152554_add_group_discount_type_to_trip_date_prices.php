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
        Schema::table('trip_date_prices', function (Blueprint $table) {
            $table->string('group_discount_type')->default(\App\Enums\GroupDiscountType::GROUP_RANGE_DISCOUNT->value)->nullable()->after('selling_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trip_date_prices', function (Blueprint $table) {
            $table->dropColumn('group_discount_type');
        });
    }
};
