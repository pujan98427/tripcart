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
        Schema::table('bookkeepings', function (Blueprint $table) {
            $table->unsignedDecimal('discount_amount', 7, 3)->after('base_price')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookkeepings', function (Blueprint $table) {
            $table->dropColumn(['discount_amount']);
        });
    }
};
