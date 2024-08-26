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
        Schema::table('users', function (Blueprint $table) {
            // Add agency_id column if it does not exist
            if (!Schema::hasColumn('users', 'agency_id')) {
                $table->foreignId('agency_id')->after('instagram_link')->nullable()->constrained('agencies')->cascadeOnUpdate()->cascadeOnDelete();
            }

            // Add timezone_id column if it does not exist
            if (!Schema::hasColumn('users', 'timezone_id')) {
                $table->foreignId('timezone_id')->after('agency_id')->nullable()->constrained('timezones')->nullOnDelete()->cascadeOnUpdate();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop columns only if they exist
            if (Schema::hasColumn('users', 'agency_id')) {
                $table->dropForeign(['agency_id']);
                $table->dropColumn('agency_id');
            }
            if (Schema::hasColumn('users', 'timezone_id')) {
                $table->dropForeign(['timezone_id']);
                $table->dropColumn('timezone_id');
            }
        });
    }
};
