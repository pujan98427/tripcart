<?php

use App\Enums\SellingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trip_dates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trip_id');
            $table->datetime('starting_at');
            $table->integer('total_pax')->nullable();
            $table->string('cutoff_time')->nullable();
            $table->string('cutoff_type')->nullable();
            $table->string('selling_price')->nullable();
            $table->string('selling_type')->default(SellingType::PER_PERSON->value);
            $table->boolean('repeat_enabled')->default(0);
            $table->json('repeats');
            $table->json('extras')->nullable();
            $table->datetime('repeat_ends_at')->nullable();
            $table->timestamps();

            $table->foreign('trip_id')->references('id')->on('trips')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_dates');
    }
};
