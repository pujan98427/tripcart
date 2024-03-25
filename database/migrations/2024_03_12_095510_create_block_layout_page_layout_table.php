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
        Schema::create('block_layout_page_layout', function (Blueprint $table) {
            $table->id();
            $table->foreignId('block_layout_id')->constrained('block_layouts');
            $table->foreignId('page_layout_id')->constrained('page_layouts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('block_layout_page_layout');
    }
};
