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
        Schema::table('payments', function (Blueprint $table) {
            $table->boolean('is_abandon_cart_email_sent')->default(0)->after('status');
            $table->timestamp('abandon_cart_email_sent_at')->nullable()->after('is_abandon_cart_email_sent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('is_abandon_cart_email_sent');
            $table->dropColumn('abandon_cart_email_sent_at');
        });
    }
};
