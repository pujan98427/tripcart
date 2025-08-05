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
        Schema::create('webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('webhook_id')->constrained('webhooks')->cascadeOnDelete();
            $table->string('event')->comment('e.g., booking.created');
            $table->json('payload')->comment('The payload sent to the webhook');
            $table->text('response')->nullable()->comment('The response from the webhook');
            $table->integer('status')->nullable()->comment('The status code of the response');
            $table->text('error_message')->nullable()->comment('The error message if the request failed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_logs');
    }
};
