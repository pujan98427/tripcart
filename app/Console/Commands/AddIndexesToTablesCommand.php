<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;
use Exception;
use Illuminate\Support\Facades\Log;

class AddIndexesToTablesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:add-indexes-from-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add indexes to all tables in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $indexes = [
            [
                'table' => 'agencies',
                'columns' => ['title', 'has_custom_domain', 'domain', 'currency', 'custom_domain', 'site_password', 'has_site_password', 'trial_ends_at', 'address1', 'address2', 'city', 'state', 'zipcode', 'phone_code', 'phone_code_id', 'phone_number', 'is_configured', 'setup_widget_complete', 'website_configured']
            ], [
                'table' => 'agency_navigations',
                'columns' => ['title', 'preview_items']
            ], [
                'table' => 'agency_navigation_menus',
                'columns' => ['name', 'general_id', 'initial_slug', 'custom_link', 'has_children', 'is_collection', 'resource_type', 'resource_id']
            ], [
                'table' => 'agency_subscriptions',
                'columns' => ['amount', 'stripe_string', 'subscription_id']
            ], [
                'table' => 'blocks',
                'columns' => ['type', 'name', 'identifier']
            ], [
                'table' => 'block_layouts',
                'columns' => ['name', 'identifier']
            ], [
                'table' => 'blog_pages',
                'columns' => ['title', 'slug', 'status']
            ], [
                'table' => 'bookings',
                'columns' => ['booking_id', 'session_id', 'subtotal', 'discount', 'amount', 'paid_amount', 'starts_at', 'ends_at', 'is_payment_settled']
            ], [
                'table' => 'booking_travellers',
                'columns' => ['honorific', 'full_name', 'email', 'phone', 'dob', 'nationality']
            ], [
                'table' => 'bookkeepings',
                'columns' => ['quantity', 'base_price', 'discount_amount']
            ], [
                'table' => 'brevos',
                'columns' => ['api_key', 'list_id']
            ], [
                'table' => 'countries',
                'columns' => ['name', 'iso3', 'iso2', 'numeric_code', 'phone_code', 'capital', 'flag_image', 'status']
            ], [
                'table' => 'custom_forms',
                'columns' => ['title', 'is_active']
            ], [
                'table' => 'custom_form_fields',
                'columns' => ['label', 'slug', 'type', 'placeholder', 'hint', 'is_required', 'is_active']
            ], [
                'table' => 'custom_form_settings',
                'columns' => ['admin_notification_to_address', 'from_name', 'from_address', 'reply_to', 'email_subject']
            ], [
                'table' => 'custom_trip_infos',
                'columns' => ['slug', 'name', 'order', 'icon', 'type', 'placeholder', 'status']
            ], [
                'table' => 'custom_trip_metas',
                'columns' => ['name']
            ], [
                'table' => 'difficulty_levels',
                'columns' => ['title', 'slug', 'icon']
            ], [
                'table' => 'email_integrations',
                'columns' => ['integration_type', 'sender_name', 'sender_email']
            ], [
                'table' => 'email_sequence_emails',
                'columns' => ['user_id', 'type', 'name', 'is_scheduled', 'trigger', 'trigger_timing', 'trigger_duration', 'trigger_unit', 'is_active', 'is_default']
            ], [
                'table' => 'email_sequence_globals',
                'columns' => ['header_image']
            ], [
                'table' => 'extra_services',
                'columns' => ['title', 'slug', 'status']
            ], [
                'table' => 'extra_service_items',
                'columns' => ['title', 'slug', 'price']
            ], [
                'table' => 'faqs',
                'columns' => ['title', 'type']
            ], [
                'table' => 'faq_groups',
                'columns' => ['title']
            ], [
                'table' => 'features',
                'columns' => ['is_redirection_enabled', 'is_custom_script_enabled', 'is_custom_css_enabled', 'is_reCaptcha_enabled', 'reCaptcha_version']
            ], [
                'table' => 'feature_redirections',
                'columns' => ['from', 'to', 'type']
            ], [
                'table' => 'galleries',
                'columns' => ['image', 'title', 'alt_text', 'width', 'height', 'size', 'full_path']
            ], [
                'table' => 'galleryables',
                'columns' => ['galleryable_id', 'galleryable_type']
            ], [
                'table' => 'gateway_methods',
                'columns' => ['name', 'slug', 'icon', 'is_active', 'sort_order']
            ], [
                'table' => 'gateway_method_consets',
                'columns' => ['is_default']
            ], [
                'table' => 'global_trip_metas',
                'columns' => ['name']
            ], [
                'table' => 'notifications',
                'columns' => ['type', 'read_at']
            ], [
                'table' => 'pages',
                'columns' => ['name', 'identifier']
            ], [
                'table' => 'page_layouts',
                'columns' => ['name', 'identifier']
            ], [
                'table' => 'page_seo_settings',
                'columns' => ['seoable_id', 'seoable_type', 'title', 'canonical_url', 'index', 'no_index', 'no_follow', 'no_archive', 'no_image_index', 'no_snippet']
            ], [
                'table' => 'page_social_seo_settings',
                'columns' => ['seoable_id', 'seoable_type', 'type', 'title', 'canonical_url']
            ], [
                'table' => 'payment_gateways',
                'columns' => ['name', 'icon', 'type', 'is_active', 'sort_order']
            ], [
                'table' => 'payment_gateway_credential_fields',
                'columns' => ['label', 'field_name', 'key_type']
            ], [
                'table' => 'payment_plans',
                'columns' => ['title', 'currency', 'monthly_stripe_string', 'monthly_charge', 'monthly_price_key', 'annual_stripe_string', 'annual_charge', 'annual_price_key', 'plan_order']
            ], [
                'table' => 'payments',
                'columns' => ['status', 'session_id']
            ], [
                'table' => 'posts',
                'columns' => ['title', 'slug', 'status', 'published', 'published_on']
            ], [
                'table' => 'post_categories',
                'columns' => ['title', 'slug', 'status']
            ], [
                'table' => 'sendgrids',
                'columns' => ['api_key']
            ], [
                'table' => 'seos',
                'columns' => ['trip', 'activity', 'destination', 'post_category', 'post', 'blog_page', 'is_breadcrumb_enabled', 'breadcrumb_separator', 'homepage_label', 'is_trip_schema_enabled', 'is_post_schema_enabled', 'is_faq_schema_enabled']
            ], [
                'table' => 'seo_details',
                'columns' => ['title']
            ], [
                'table' => 'seo_page_types',
                'columns' => ['title', 'status']
            ], [
                'table' => 'sequence_entries',
                'columns' => ['user_id', 'resourceable_type', 'resourceable_id', 'sequence_email_id', 'is_pending', 'is_executed', 'execute_at']
            ], [
                'table' => 'smtps',
                'columns' => ['host', 'port', 'username', 'password']
            ], [
                'table' => 'social_media_types',
                'columns' => ['title', 'identifier', 'icon', 'status']
            ], [
                'table' => 'subscriptions',
                'columns' => ['name', 'stripe_price', 'quantity', 'trial_ends_at', 'ends_at']
            ], [
                'table' => 'subscription_items',
                'columns' => ['stripe_product', 'quantity']
            ], [
                'table' => 'timezones',
                'columns' => ['text', 'value', 'abbr', 'offset', 'isdst']
            ], [
                'table' => 'travel_categories',
                'columns' => ['title', 'slug', 'disabled']
            ], [
                'table' => 'trips',
                'columns' => ['type','name', 'duration_type', 'duration_value_day','hours','minutes', 'starting_date_time', 'is_active', 'is_published', 'itinerary_title', 'initial_factory', 'faq_section_title']
            ], [
                'table' => 'trip_activities',
                'columns' => ['name', 'slug', 'is_active']
            ], [
                'table' => 'trip_dates',
                'columns' => ['starting_at', 'total_pax', 'cutoff_time', 'cutoff_type', 'repeat_enabled', 'repeat_ends_at']
            ], [
                'table' => 'trip_date_prices',
                'columns' => ['selling_price', 'selling_type', 'crossed_price', 'has_group_discount']
            ], [
                'table' => 'trip_destinations',
                'columns' => ['name', 'slug', 'is_active']
            ], [
                'table' => 'trip_faqs',
                'columns' => ['faqable_type', 'faqable_id', 'order']
            ], [
                'table' => 'trip_group_discounts',
                'columns' => ['min_person', 'max_person', 'price']
            ], [
                'table' => 'trip_include_excludes',
                'columns' => ['includes_title', 'excludes_title']
            ], [
                'table' => 'trip_infos',
                'columns' => ['name', 'order', 'icon', 'type', 'placeholder']
            ], [
                'table' => 'trip_itineraries',
                'columns' => ['title', 'day', 'accommodation']
            ], [
                'table' => 'trip_maps',
                'columns' => ['title', 'map_type']
            ], [
                'table' => 'trip_meals',
                'columns' => ['name']
            ], [
                'table' => 'trip_metas',
                'columns' => ['metaable_id', 'metaable_type']
            ], [
                'table' => 'trip_prices',
                'columns' => ['selling_price', 'selling_type', 'crossed_price', 'is_default', 'min_pax', 'max_pax', 'has_group_discount']
            ], [
                'table' => 'trip_price_categories',
                'columns' => ['label', 'localized', 'is_default', 'is_system_populated', 'status']
            ], [
                'table' => 'users',
                'columns' => ['first_name', 'last_name', 'slug', 'avatar', 'email', 'new_user_email', 'new_user_email_verified_at', 'phone', 'email_verified_at', 'last_seen_at', 'user_type', 'last_login_at', 'is_active', 'trial_ends_at']
            ], [
                'table' => 'user_trip_infos',
                'columns' => ['order', 'value', 'infoable_id', 'infoable_type']
            ], [
                'table' => 'trip_booking_status',
                'columns' => ['booking_count', 'starts_at']
            ], [
                'table' => 'user_toggles',
                'columns' => ['identifier', 'value','value_type']
            ], [
                'table' => 'timezones',
                'columns' => ['text', 'value','abbr', 'offset', 'isdst']
            ], [
                'table' => 'tour_tabs',
                'columns' => ['name', 'slug', 'target_id','order','status']
            ]
        ];
        foreach ($indexes as $index) {
            $table_original_name = $index['table'];
            $columns = $index['columns'];

            try {
                $this->info(" ********************************** Indexing begins to Table: {$table_original_name} ********************************** ");
                $tableName =  "swe_$table_original_name";
                Schema::table($table_original_name, function (Blueprint $table) use ($columns, $table_original_name, $tableName) {
                    foreach ($columns as $column) {
                        $indexName = Str::snake("idx_{$tableName}_{$column}");
                        if (!Schema::hasIndex($table_original_name, $indexName)) {
                            $table->index($column, $indexName);
                            $this->info("Indexed on table: {$table_original_name} for column: {$column}");
                        } else {
                            $this->error("Index already exists on table: {$table_original_name} for column: {$column}");
                        }
                    }
                });
                $this->info(" ********************************** Indexes completed for table: {$table_original_name} ********************************** ");
            } catch (Exception $e) {
                $errorMessage = "Failed to add indexes to table: {$table_original_name}. Error: " . $e->getMessage();
                $this->error($errorMessage);
                Log::error($errorMessage);
            }
        }

        $this->info('Indexing process completed.');
    }
}
