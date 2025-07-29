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
        Schema::create('trip_advisor_review_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained('agencies')->onDelete('cascade');
            $table->boolean('is_completed')->default(false);
            $table->string('location_id');
            $table->integer('limit')->default(20);
            $table->string('offset')->nullable();
            $table->integer('total_reviews')->default(0);
            $table->integer('remaining_reviews')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_advisor_review_status');
    }
};
