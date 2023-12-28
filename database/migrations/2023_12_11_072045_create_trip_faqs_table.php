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
        Schema::create('trip_faqs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trip_id')->default(null);
            $table->string('faqable_type')->default(\App\Models\FaqGroup::class);
            $table->string('faqable_id');
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->foreign('trip_id')->on('trips')->references('id')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
