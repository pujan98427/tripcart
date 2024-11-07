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
        Schema::table('payment_gateways', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
        Schema::table('payment_labels', function (Blueprint $table) {
            $table->boolean('is_active')->after('payment_label')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_gateways', function (Blueprint $table) {
            $table->boolean('is_active')->after('description')->default(true);
        });
        Schema::table('payment_labels', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });        
    }
};
