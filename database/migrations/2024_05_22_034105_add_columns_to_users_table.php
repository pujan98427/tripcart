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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->after('email')->nullable()->unique();
            $table->foreignId('agency_id')->nullable()->constrained('agencies')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('designation')->nullable();
            $table->text('bio')->nullable();
            $table->text('facebook_link')->nullable();
            $table->text('linkedin_link')->nullable();
            $table->text('twitter_link')->nullable();
            $table->text('youtube_link')->nullable();
            $table->text('instagram_link')->nullable();
            $table->foreignId('timezone_id')->nullable()->constrained('timezones')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('swe_users_agency_id_foreign');
            $table->dropForeign('swe_users_timezone_id_foreign');
            $table->dropColumn([
                'username',
                'agency_id',
                'designation',
                'bio',
                'facebook_link',
                'linkedin_link',
                'twitter_link',
                'youtube_link',
                'instagram_link',
                'timezone_id',
            ]);
        });
    }
};
