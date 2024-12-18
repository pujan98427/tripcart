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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('slug');
            $table->unsignedInteger('pageable_id');
            $table->string('pageable_type');
            $table->timestamp('date')->useCurrent();
            $table->foreignId('custom_form_id')->constrained('custom_forms')->cascadeOnUpdate();
            $table->foreignId('agency_id')->constrained('agencies')->cascadeOnUpdate();
            $table->json('other_details')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
