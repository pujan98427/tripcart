<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trip_price_groups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trip_price_id');
            $table->integer('min_person')->default(1);
            $table->integer('max_person')->nullable();
            $table->string('price')->nullable();
            $table->timestamps();

            $table->foreign('trip_price_id')->references('id')->on('trip_prices')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_price_groups');
    }
};
