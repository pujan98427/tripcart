<?php

use App\Enums\DurationType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('duration_type')->default(DurationType::DAY->value);
            $table->unsignedInteger('duration_value_day');
            $table->unsignedInteger('duration_value_night')->nullable();
            $table->dateTime('starting_date_time')->nullable();
            $table->json('age_range')->nullable();
            $table->boolean('has_cut_off')->default(false);
            $table->dateTime('cut_off_date_time')->nullable();
            $table->text('video_url')->nullable();
            $table->longText('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('itinerary_title')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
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
