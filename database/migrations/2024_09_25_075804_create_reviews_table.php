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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('review_label')->nullable();
            $table->string('rapid_api_key')->nullable();
            $table->boolean('show_tripadvisor_review')->default(false);
            $table->string('tripadvisor_business_url')->nullable();
            $table->boolean('show_google_review')->default(false);
            $table->string('google_place_id')->nullable();
            $table->boolean('show_trustpilot_review')->default(false);
            $table->string('trustpilot_business_url')->nullable();
            $table->string('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
