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
        Schema::create('travel_insurances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->string('slug')->unique()->comment('Unique slug for the travel insurance');
            $table->string('section_title')->comment('Title of the travel insurance');
            $table->longText('description')->nullable()->comment('Description of the travel insurance');
            $table->string('question')->nullable()->comment('question for the travel insurance');
            $table->string('yes_label')->default('Yes')->comment('Label for the Yes option');
            $table->string('no_label')->default('No')->comment('Label for the No option');
            $table->string('insurance_plans_title')->default('Plan Name')->comment('Plan Name of the travel insurance');
            $table->string('view_details_button_label')->default('View Details')->comment('Label for the View Details button');
            $table->boolean('display_per_day_price_breakdown')->default(false)->comment('Display per day price breakdown');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_insurances');
    }
};
