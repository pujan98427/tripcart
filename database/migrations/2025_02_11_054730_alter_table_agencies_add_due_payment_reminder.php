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
            $table->integer('due_payment_reminder')->default('7');
            $table->string('checkout_message')->default('Please ensure the remaining payment is made by {payment_due_date} to confirm your booking.');
            $table->boolean('deposit_for_late_bookings')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agencies', function (Blueprint $table) {
            $table->dropColumn('due_payment_reminder');
            $table->dropColumn('checkout_message');
            $table->dropColumn('deposit_for_late_bookings');
        });
    }
};
