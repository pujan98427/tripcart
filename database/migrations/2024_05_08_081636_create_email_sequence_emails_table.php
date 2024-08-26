<?php

use App\Enums\TriggerType;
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
        Schema::create('email_sequence_emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constraint('users')->cascadeOnDelete();
            $table->string('type')->default('admin');
            $table->string('name');
            $table->text('subject');
            $table->longText('body');
            $table->boolean('is_scheduled')->default(0);
            $table->string('trigger')->default(TriggerType::BookingConfirmed->value);
            $table->string('trigger_timing')->comment('Before or After');
            $table->string('trigger_duration')->comment('Actual time to send the email like 1,2 or 3');
            $table->string('trigger_unit')->comment('Unit of duration like days or hours or minute');
            $table->boolean('is_active')->default(1);
            $table->boolean('is_default')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_sequence_emails');
    }
};
