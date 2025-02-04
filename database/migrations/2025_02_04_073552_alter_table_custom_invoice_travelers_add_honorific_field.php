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
        Schema::table('custom_invoice_travelers', function (Blueprint $table) {
            $table->string('honorific')->nullable();
            $table->string('nationality')->nullable();
            $table->string('phone_number')->nullable();
            $table->timestamp('dob')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('custom_invoice_travelers', function (Blueprint $table) {
            $table->dropColumn('honorific');
            $table->dropColumn('nationality');
            $table->dropColumn('phone_number');
            $table->dropColumn('dob');
        });
    }
};
