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
        // brevos
        Schema::table('brevos', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // custom_trip_metas
        Schema::table('custom_trip_metas', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // custom_trip_infos
        Schema::table('custom_trip_infos', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // difficulty_levels
        Schema::table('difficulty_levels', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // email_integrations
        Schema::table('email_integrations', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // extra_service_items
        Schema::table('extra_service_items', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // extra_service
        Schema::table('extra_services', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // faq_groups
        Schema::table('faq_groups', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // faq
        Schema::table('faqs', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // galleries
        Schema::table('galleries', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // post_categories
        Schema::table('post_categories', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // posts
        Schema::table('posts', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // send_grids
        Schema::table('sendgrids', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // smtps
        Schema::table('smtps', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // subscriptions
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // trip_activities
        Schema::table('trip_activities', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // trip_price_category
        Schema::table('trip_price_categories', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // trips
        Schema::table('trips', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // user_page_blocks
        Schema::table('user_page_blocks', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
        // user_page_layouts
        Schema::table('user_page_layouts', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->constrained("agencies")->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // brevos
        Schema::table('brevos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // custom_trip_metas
        Schema::table('custom_trip_metas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // custom_trip_infos
        Schema::table('custom_trip_infos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // difficulty_levels
        Schema::table('difficulty_levels', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // email_integrations
        Schema::table('email_integrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // extra_service_items
        Schema::table('extra_service_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // extra_service
        Schema::table('extra_services', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // faq_groups
        Schema::table('faq_groups', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // faq
        Schema::table('faqs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // galleries
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // post_categories
        Schema::table('post_categories', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // posts
        Schema::table('posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // send_grids
        Schema::table('sendgrids', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // smtps
        Schema::table('smtps', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // subscriptions
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // trip_activities
        Schema::table('trip_activities', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // trip_price_category
        Schema::table('trip_price_categories', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // trips
        Schema::table('trips', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // user_page_blocks
        Schema::table('user_page_blocks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
        // user_page_layouts
        Schema::table('user_page_layouts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
    }
};
