<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// seeder to change the values from string to array in admin_notification_to_address column

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $connection = DB::connection();
        $database = $connection->getDatabaseName();
        $prefix = $connection->getTablePrefix();
        $tableWithPrefix = $prefix . 'custom_form_settings';

        // First, drop any existing indexes on the admin_notification_to_address column
        $indexes = $connection->select(
            "SELECT INDEX_NAME FROM information_schema.statistics WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?",
            [$database, $tableWithPrefix, 'admin_notification_to_address']
        );

        foreach ($indexes as $index) {
            if ($index->INDEX_NAME !== 'PRIMARY') {
                $connection->statement("ALTER TABLE {$tableWithPrefix} DROP INDEX {$index->INDEX_NAME}");
            }
        }

        // Now change the column type to TEXT using Schema
        Schema::table('custom_form_settings', function (Blueprint $table) {
            $table->text('admin_notification_to_address')->nullable()->default(null)->change();
        });

        // Recreate indexes with proper key lengths for TEXT columns
        $connection->statement("ALTER TABLE {$tableWithPrefix} ADD INDEX idx_admin_notification_to_address (admin_notification_to_address(255))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $connection = DB::connection();
        $prefix = $connection->getTablePrefix();
        $tableWithPrefix = $prefix . 'custom_form_settings';

        // Drop the index we created
        $connection->statement("ALTER TABLE {$tableWithPrefix} DROP INDEX idx_admin_notification_to_address");

        // Change back to VARCHAR using Schema
        Schema::table('custom_form_settings', function (Blueprint $table) {
            $table->string('admin_notification_to_address')->nullable()->change();
        });

        // Recreate the original indexes
        $connection->statement("ALTER TABLE {$tableWithPrefix} ADD INDEX idx_admin_notification_to_address (admin_notification_to_address)");
    }
};
