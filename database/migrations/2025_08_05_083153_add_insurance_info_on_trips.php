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
        Schema::table('trips', function (Blueprint $table) {
            $table->boolean('mandatory_insurance')->default(false)->comment('Indicates if insurance is mandatory for the trip');
            $table->enum('insurance_type', ['predefined', 'affiliate_link'])->nullable()->comment('Type of insurance for the trip, either predefined or affiliate link');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn('mandatory_insurance');
            $table->dropColumn('insurance_type');
        });
    }
};
