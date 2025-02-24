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
            $table->string('age_group')->after('slug')->nullable();
            $table->string('description')->after('age_group')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trip_price_categories', function (Blueprint $table) {
            $table->dropColumn('age_group');
            $table->dropColumn('description');
        });
    }
};
