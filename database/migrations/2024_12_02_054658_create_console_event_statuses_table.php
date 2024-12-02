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
        Schema::create('console_event_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('event_flag');
            $table->unsignedBigInteger('event_max_id')->nullable();
            $table->timestamp('event_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('console_event_statuses');
    }
};
