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
        // Create the access_credentials table to store API credentials for each agency
        Schema::create('access_credentials', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique(); // Unique identifier for the credential set
            $table->foreignId('agency_id')->constrained('agencies')->onDelete('cascade'); // Reference to agencies table
            $table->string('name'); // Name of the credential set
            $table->text('access_type')->nullable(); // Type of access (optional)
            $table->string('api_key')->unique(); // Unique API key
            $table->string('api_secret')->nullable(); // API secret (optional)
            $table->boolean('is_active')->default(true); // Whether the credential is active
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_credentials');
    }
};
