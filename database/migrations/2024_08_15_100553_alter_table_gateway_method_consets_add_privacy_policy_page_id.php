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
        Schema::table('gateway_method_consets', function (Blueprint $table) {
            $table->unsignedBigInteger('privacy_policy_page_id')->after('terms_condition_page_id')->nullable();
            $table->foreign('privacy_policy_page_id')->references('id')->on('blog_pages');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gateway_method_consets', function (Blueprint $table) {
            $table->foreign('privacy_policy_page_id')->references('id')->on('blog_pages');
        });
    }
};
