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
        Schema::create('sequence_entries', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id');
            $table->string('resourceable_type');
            $table->unsignedInteger('resourceable_id');
            $table->json('customer_details')->nullable();
            $table->unsignedInteger('sequence_email_id');
            $table->boolean('is_pending');
            $table->boolean('is_executed');
            $table->timestamp('execute_at');
            $table->timestamp('executed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sequence_entries');
    }
};
