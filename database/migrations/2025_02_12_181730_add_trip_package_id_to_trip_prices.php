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
        Schema::table('trip_prices', function (Blueprint $table) {
            $table->foreignId('trip_package_id')->nullable()->after('trip_price_category_id')->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trip_prices', function (Blueprint $table) {
            $table->dropConstrainedForeignId('trip_package_id');
        });
    }
};
