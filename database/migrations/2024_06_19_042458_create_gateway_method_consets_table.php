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
            $table->foreignId('gateway_method_id')->constrained()->onDelete('cascade');
            $table->text('privacy_consent')->nullable();
            $table->foreignId('payment_gateway_id')->constrained()->onDelete('cascade');
            $table->timestamps();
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
