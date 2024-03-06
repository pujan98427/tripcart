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
        Schema::create('agency_navigation_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_navigation_id')->constrained('agency_navigations')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('agency_navigation_menus')->cascadeOnDelete();
            $table->string('name');
            $table->string('general_id')->nullable()->comment('The column is for regenerate resources column and easy reading purpose.');
            $table->boolean('has_children')->default(0);
            $table->boolean('is_collection')->default(0);
            $table->string('resource_type')->nullable();
            $table->string('resource_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agency_navigation_menus');
    }
};
