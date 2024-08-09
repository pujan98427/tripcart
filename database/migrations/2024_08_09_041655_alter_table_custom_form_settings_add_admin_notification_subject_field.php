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
        Schema::table('custom_form_settings', function (Blueprint $table) {
            $table->string('admin_notification_subject')->after('admin_notification_to_address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('custom_form_settings', function (Blueprint $table) {
            $table->dropColumn('admin_notification_subject');
        });
    }
};
