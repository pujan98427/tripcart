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
        Schema::table('agencies', function (Blueprint $table) {
            $table->string('cloudflare_zone_id', 255)->nullable();
            $table->string('cloudflare_nameserver_1', 255)->nullable();
            $table->string('cloudflare_nameserver_2', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agencies', function (Blueprint $table) {
            $table->dropColumn('cloudflare_zone_id');
            $table->dropColumn('cloudflare_nameserver_1');
            $table->dropColumn('cloudflare_nameserver_2');
        });
    }
};
