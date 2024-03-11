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
        Schema::table('trip_faqs', function (Blueprint $table) {
            $table->string('section_title')->nullable()->after('faqable_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trip_faqs', function (Blueprint $table) {
            $table->dropColumn(['section_title']);
        });
    }
};
