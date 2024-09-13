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
        Schema::create('global_room_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId("agency_id")->constrained("agencies")->cascadeOnDelete();
            $table->string('room_type');
            $table->string('slug');
            $table->integer('no_of_guests');
            $table->string('description')->nullable();
            $table->boolean("status")->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('global_room_settings');
    }
};
