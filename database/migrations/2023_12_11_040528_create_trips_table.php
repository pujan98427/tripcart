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
            $table->unsignedInteger('duration_value');
            $table->dateTime('starting_date_time');
            $table->string('age_range')->nullable();
            $table->boolean('has_cut_off')->default(false);
            $table->dateTime('cut_off_date_time')->nullable();
            $table->longText('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('trip_destination_id')->constrained('trip_destinations')->onDelete('cascade');
            $table->foreignId('trip_activity_id')->constrained('trip_activities')->onDelete('cascade');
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
