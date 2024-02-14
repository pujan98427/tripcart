<?php

use App\Enums\DurationType;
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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('duration_type')->default(DurationType::Day->value);
            $table->unsignedInteger('duration_value_day')->nullable();
            $table->dateTime('starting_date_time')->nullable();
            $table->json('age_range')->nullable();
            $table->text('video_url')->nullable();
            $table->longText('excerpt')->nullable();
            $table->longText('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('itinerary_title')->nullable();
            $table->json('buffer_time')->nullable();
            $table->boolean('initial_factory')->default(true);
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('difficulty_level_id')->nullable()->constrained('difficulty_levels')->onDelete('set null');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
