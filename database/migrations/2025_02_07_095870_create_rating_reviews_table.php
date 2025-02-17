<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rating_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->string('username');
            $table->decimal('rating', 2, 1);
            $table->string('title')->nullable();
            $table->text('description');
            $table->string('user_avatar')->nullable();
            $table->timestamp('review_time');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rating_reviews');
    }
}; 