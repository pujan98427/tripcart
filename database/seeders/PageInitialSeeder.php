<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PageInitialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('pages')->truncate();;
        DB::table('page_layouts')->truncate();;
        DB::table('blocks')->truncate();;
        DB::table('block_layouts')->truncate();;
        DB::table('block_layout_page_layout')->truncate();;
        DB::table('user_page_blocks')->truncate();;
        DB::table('user_page_layouts')->truncate();;

        Schema::enableForeignKeyConstraints();

        $this->call([
            PageSeeder::class,
            PageLayoutSeeder::class,
            BlockSeeder::class,
            BlockLayoutSeeder::class,
            BlockLayoutPageLayoutSeeder::class,
            // BlogDefaultPageLayoutSeeder::class
        ]);
    }
}
