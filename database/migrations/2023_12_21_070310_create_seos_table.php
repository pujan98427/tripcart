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
        Schema::create('seos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('trip');
            $table->string('activity');
            $table->string('destination');
            $table->boolean('is_breadcrumb_enabled')->default(true);
            $table->string('breadcrumb_separator');
            $table->string('homepage_label')->nullable();
            $table->boolean('is_trip_schema_enabled')->default(true);
            $table->boolean('is_post_schema_enabled')->default(true);
            $table->boolean('is_faq_schema_enabled')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo');
    }
};
