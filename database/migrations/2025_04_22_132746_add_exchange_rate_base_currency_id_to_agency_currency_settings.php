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
        Schema::table('agency_currency_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('exchange_rate_base_currency_id')->nullable()->after('exchange_rate');
            $table->foreign('exchange_rate_base_currency_id', 'fk_acs_erbc_id')
                ->references('id')
                ->on('currencies')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agency_currency_settings', function (Blueprint $table) {
            $table->dropForeign('fk_acs_erbc_id');
            $table->dropColumn('exchange_rate_base_currency_id');
        });
    }
};
