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
        Schema::table('custom_booking_travelers', function (Blueprint $table) {
            $table->dateTime('dob')->nullable()->after('is_lead_traveler');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('custom_booking_travelers', function (Blueprint $table) {
            $table->dropColumn('dob');
        });
    }
};
