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
        Schema::create('trip_include_excludes', function (Blueprint $table) {
            $table->id();
            $table->mediumText('includes');
            $table->mediumText('excludes');
            $table->foreignId('trip_id')->constrained('trips')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_include_excludes');
    }
};
