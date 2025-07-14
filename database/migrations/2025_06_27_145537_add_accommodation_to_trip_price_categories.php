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
        Schema::table('trip_price_categories', function (Blueprint $table) {
            $table->boolean("accommodation")->default(true)->after('is_system_populated')->comment('Indicates if the price category includes accommodation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trip_price_categories', function (Blueprint $table) {
            $table->dropColumn('accommodation');
        });
    }
};
