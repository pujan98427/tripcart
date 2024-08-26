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
        Schema::table('sequence_entries', function (Blueprint $table) {
            $table->foreignId('agency_id')->after('id')->nullable()->constrained('agencies')->cascadeOnUpdate()->cascadeOnDelete();
        });
        Schema::table('email_sequence_emails', function (Blueprint $table) {
            $table->foreignId('agency_id')->after('id')->nullable()->constrained('agencies')->cascadeOnUpdate()->cascadeOnDelete();
        });
        Schema::table('email_sequence_globals', function (Blueprint $table) {
            $table->foreignId('agency_id')->after('id')->nullable()->constrained('agencies')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sequence_entries', function (Blueprint $table) {
            $table->dropForeign(['agency_id']);
            $table->dropColumn('agency_id');
        });
        Schema::table('email_sequence_emails', function (Blueprint $table) {
            $table->dropForeign(['agency_id']);
            $table->dropColumn('agency_id');
        });
        Schema::table('email_sequence_globals', function (Blueprint $table) {
            $table->dropForeign(['agency_id']);
            $table->dropColumn('agency_id');
        });
    }
};
