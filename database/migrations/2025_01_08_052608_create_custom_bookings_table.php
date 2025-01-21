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
        Schema::create('custom_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code');
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->longText('description')->nullable();
            $table->foreignId('trip_id')->constrained('trips')->onDelete('cascade');
            $table->date('start_at')->nullable();
            $table->date('end_at')->nullable();
            $table->time('time')->nullable();
            $table->integer('max_travelers')->nullable();
            $table->integer('current_travelers')->default(0)->nullable();
            $table->integer('payment_type')->default(0)->comment("0: Group Payment, 1: Individual Payment");
            $table->double('price')->nullable();
            $table->string('payment_flag')->nullable();
            $table->string('payment_code')->nullable();
            $table->text('admin_notes')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_bookings');
    }
};
