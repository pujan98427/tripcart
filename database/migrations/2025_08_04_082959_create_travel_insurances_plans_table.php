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
        Schema::create('travel_insurance_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->foreignId('travel_insurance_id')->comment('Foreign key to travel_insurances table')->constrained('travel_insurances')->onDelete('cascade');
            $table->string('slug')->comment('Unique slug for the plan within agency');
            $table->string('title')->comment('Name of the travel insurance plan');
            $table->text('short_description')->nullable()->comment('Short description of the travel insurance plan');
            $table->enum('pricing_type', ['fixed', 'percentage'])->default('fixed')->comment('Pricing type');
            $table->decimal('fixed_price', 10, 2)->default(0)->comment('Fixed price for the plan');
            $table->decimal('percentage', 5, 2)->default(0)->comment('Percentage of trip cost');
            $table->longText('coverage_details')->nullable()->comment('Coverage details');
            $table->string('label')->nullable()->comment('Label for the plan');
            $table->boolean('is_active')->default(true)->comment('Indicates if the plan is active');
            $table->timestamps();

            $table->unique(['agency_id', 'slug'], 'unique_agency_plan_slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_insurance_plans');
    }
};
