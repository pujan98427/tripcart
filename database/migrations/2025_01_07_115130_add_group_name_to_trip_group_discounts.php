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
        Schema::table('trip_group_discounts', function (Blueprint $table) {
            $table->string('group_name')->nullable()->after('id');
            $table->boolean('is_active')->default(true)->after('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trip_group_discounts', function (Blueprint $table) {
            $table->dropColumn('group_name');
            $table->dropColumn('is_active');
        });
    }
};
