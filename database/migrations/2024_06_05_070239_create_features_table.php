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
        Schema::create('features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('agency_id')->constrained('agencies')->cascadeOnDelete();
            $table->boolean('is_redirection_enabled')->default(0);
            $table->boolean('is_custom_script_enabled')->default(0);
            $table->boolean('is_custom_css_enabled')->default(0);
            $table->boolean('is_reCaptcha_enabled')->default(0);
            $table->longText('custom_scripts_header')->nullable();
            $table->longText('custom_scripts_body')->nullable();
            $table->longText('custom_scripts_footer')->nullable();
            $table->longText('custom_css')->nullable();
            $table->string('reCaptcha_version')->nullable();
            $table->text('reCaptcha_site_key')->nullable();
            $table->text('reCaptcha_callback')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('features');
    }
};
