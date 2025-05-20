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
        Schema::table('bookings', function (Blueprint $table) {
            $table->boolean('is_manual_booking')->default(false)->after('slug');
            $table->integer('price_per_traveller')->nullable()->after('is_manual_booking');
            $table->timestamp('booked_date')->nullable()->after('price_per_traveller');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('is_manual_booking');
            $table->dropColumn('price_per_traveller');
            $table->dropColumn('booked_date');
        });
    }
};
