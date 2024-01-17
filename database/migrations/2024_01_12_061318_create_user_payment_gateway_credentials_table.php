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
        Schema::create('user_payment_gateway_credentials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('payment_gateway_credential_field_id');
            $table->text('value');
            $table->timestamps();

            $table
                ->foreign('payment_gateway_credential_field_id', 'fk_pgcf_id')
                ->references('id')
                ->on('payment_gateway_credential_fields')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_payment_gateway_credentials');
    }
};
