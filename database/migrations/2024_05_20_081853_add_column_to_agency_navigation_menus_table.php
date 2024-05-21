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
        Schema::table('agency_navigation_menus', function (Blueprint $table) {
            $table->string('custom_link')->after('initial_slug')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agency_navigation_menus', function (Blueprint $table) {
             $table->dropColumn('custom_link');
        });
    }
};
