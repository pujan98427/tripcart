<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('page_seo_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seoable_id');
            $table->string('seoable_type');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->boolean('index')->default(false);
            $table->boolean('no_index')->default(false);
            $table->boolean('no_follow')->default(false);
            $table->boolean('no_archive')->default(false);
            $table->boolean('no_image_index')->default(false);
            $table->boolean('no_snippet')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_seo_settings');
    }
};
