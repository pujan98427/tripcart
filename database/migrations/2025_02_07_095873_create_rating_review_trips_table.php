<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rating_review_trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rating_review_id')
                ->constrained()
                ->onDelete('cascade');
            $table->foreignId('trip_id')
                ->constrained()
                ->onDelete('cascade');
            $table->timestamps();

            // Prevent duplicate associations
            $table->unique(['rating_review_id', 'trip_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rating_review_trips');
    }
}; 