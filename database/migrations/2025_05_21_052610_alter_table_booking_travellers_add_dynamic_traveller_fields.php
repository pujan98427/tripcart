<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('booking_travellers', function (Blueprint $table) {
            $table->boolean('is_dynamic_traveller')->default(false);
            $table->longText('other_info')->nullable();
        });
        $prefix = DB::getTablePrefix();
        DB::statement("ALTER TABLE `{$prefix}booking_travellers` 
                        CHANGE COLUMN `honorific` `honorific` VARCHAR(255) NULL DEFAULT NULL, 
                        CHANGE COLUMN `full_name` `full_name` VARCHAR(255) NULL DEFAULT NULL, 
                        CHANGE COLUMN `dob` `dob` DATETIME NULL DEFAULT NULL, 
                        CHANGE COLUMN `nationality` `nationality` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;
                    ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_travellers', function (Blueprint $table) {
            $table->dropColumn(['is_dynamic_traveller', 'other_info']);
        });
        $prefix = DB::getTablePrefix();
        DB::statement("ALTER TABLE `{$prefix}booking_travellers` 
                        CHANGE COLUMN `honorific` `honorific` VARCHAR(255) NOT NULL, 
                        CHANGE COLUMN `full_name` `full_name` VARCHAR(255) NOT NULL, 
                        CHANGE COLUMN `dob` `dob` DATETIME NOT NULL, 
                        CHANGE COLUMN `nationality` `nationality` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
                    ");
    }
};
