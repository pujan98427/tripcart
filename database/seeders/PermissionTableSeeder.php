<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**
         * Truncate the permissions table.
         */
        Permission::firstOrCreate(['name' => 'manage_tours', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'manage_posts', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'manage_pages', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'admin_access', 'guard_name' => 'web']);
    }
}
