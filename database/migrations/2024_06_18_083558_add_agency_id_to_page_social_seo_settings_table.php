<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('seos', function (Blueprint $table) {
            $table->foreignId("agency_id")->nullable()->after('user_id')->constrained("agencies")->cascadeOnDelete();
        });

        Schema::table('page_social_seo_settings', function (Blueprint $table) {
            $table->bigInteger("seoable_id")->nullable()->change();
            $table->string("canonical_url")->nullable()->after('description');
            $table->foreignId("social_media_type_id")->nullable()->after('seoable_type')->constrained()->nullOnDelete();
            $table->foreignId("agency_id")->nullable()->after('seoable_type')->constrained("agencies")->cascadeOnDelete();
        });

        Schema::table('page_seo_settings', function (Blueprint $table) {
            $table->bigInteger("seoable_id")->nullable()->change();
            $table->foreignId("agency_id")->nullable()->after('seoable_type')->constrained("agencies")->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });

        Schema::table('page_social_seo_settings', function (Blueprint $table) {
            $table->dropColumn('canonical_url');
            $table->dropConstrainedForeignId('social_media_type_id');
            $table->dropConstrainedForeignId('agency_id');
        });

        Schema::table('page_seo_settings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
        });
    }
};
