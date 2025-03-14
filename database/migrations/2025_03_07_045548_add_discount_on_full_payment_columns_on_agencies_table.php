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
        Schema::table('agencies', function (Blueprint $table) {
            $table->boolean('discount_on_full_payment')->default(false);
            $table->integer('discount_on_full_payment_value')->default(0);
            $table->text('discount_on_full_payment_description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trip_room_settings', function (Blueprint $table) {
            $table->dropColumn('discount_on_full_payment');
            $table->dropColumn('discount_on_full_payment_value');
            $table->dropColumn('discount_on_full_payment_description');
        });
    }
};
