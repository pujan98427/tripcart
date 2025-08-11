<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_booking_links', function (Blueprint $table) {
            // Drop the old foreign key
            $table->dropForeign(['trip_id']);

            // Add the new one with cascade
            $table->foreign('trip_id')
                ->references('id')
                ->on('trips')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('custom_booking_links', function (Blueprint $table) {
            // Drop the cascade foreign key
            $table->dropForeign(['trip_id']);

            // Restore original restrict behavior
            $table->foreign('trip_id')
                ->references('id')
                ->on('trips')
                ->restrictOnDelete()
                ->restrictOnUpdate();
        });
    }
};
