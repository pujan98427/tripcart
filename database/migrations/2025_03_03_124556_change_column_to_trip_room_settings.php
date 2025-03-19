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
        Schema::table('trip_room_settings', function (Blueprint $table) {
            $table->dropForeign(['global_room_setting_id']);
            $table->foreign('global_room_setting_id')->references('id')->on('global_room_settings')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trip_room_settings', function (Blueprint $table) {
            //
        });
    }
};
