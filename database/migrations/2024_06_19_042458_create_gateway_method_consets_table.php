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
        Schema::create('gateway_method_consets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('default_payment_gateway_id');
            $table->text('gateway_method_ids');
            $table->text('privacy_consent')->nullable();
            $table->unsignedBigInteger('terms_condition_page_id')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->foreign('default_payment_gateway_id')->references('id')->on('payment_gateways');
            $table->foreign('terms_condition_page_id')->references('id')->on('blog_pages');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gateway_method_consets');
    }
};
