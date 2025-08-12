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
        Schema::create('travel_insurance_plan_trip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();
            $table->foreignId('travel_insurance_plan_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string("title");
            $table->string("slug");
            $table->text("short_description");
            $table->enum("pricing_type", ['fixed', 'percentage'])->default('fixed');
            $table->decimal("price", 10, 2);
            $table->longText("coverage_details")->nullable()->comment('Details of the coverage provided by the insurance');
            $table->string("label")->nullable();
            $table->boolean("is_default")->default(false);
            $table->integer("order")->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_insurance_trip');
    }
};
