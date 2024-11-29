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
        Schema::table('bookings', function (Blueprint $table) {
            $table->timestamp('manually_completed_at')->nullable()->after('note');
            $table->boolean('manually_completed')->default(false)->after('note');
            $table->foreignId('manually_completed_by')->nullable()->after('note')->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('manually_completed_at');
            $table->dropColumn('manually_completed');
            $table->dropConstrainedForeignId('manually_completed_by');
        });
    }
};
