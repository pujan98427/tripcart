<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class PopulateAgencyIdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tables = [
            'blog_pages',
            'brevos',
            'email_sequence_emails',
            'email_sequence_globals',
            'custom_trip_metas',
            'custom_trip_infos',
            'difficulty_levels',
            'email_integrations',
            'extra_service_items',
            'extra_services',
            'faq_groups',
            'faqs',
            'galleries',
            'post_categories',
            'posts',
            'seos',
            'sequence_entries',
            'sendgrids',
            'smtps',
            'subscriptions',
            'trip_destinations',
            'trip_activities',
            'trip_price_categories',
            'trips',
            'user_page_blocks',
            'user_page_layouts',
            'user_payment_gateway_credentials',
        ];

        $prefix = Config::get('database.connections.' . \config('database.default') . '.prefix');
        foreach ($tables as $table) {
            DB::table($table)
                ->join('users', "$table.user_id", '=', 'users.id')
                ->whereNull("$table.agency_id")
                ->update(["$table.agency_id" => DB::raw("{$prefix}users.agency_id")]);
        }
    }
}
