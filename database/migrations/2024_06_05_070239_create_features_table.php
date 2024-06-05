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
            $table->string('redirection_from')->nullable();
            $table->string('redriection_to')->nullable();
            $table->string('redirection_type')->nullable();
            $table->longText('custom_scripts_header')->nullable();
            $table->longText('custom_scripts_body')->nullable();
            $table->longText('custom_scripts_footer')->nullable();
            $table->longText('custom_css')->nullable();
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
