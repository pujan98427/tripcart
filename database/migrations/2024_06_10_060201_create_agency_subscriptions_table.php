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
        Schema::create('agency_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('agency_id')->nullable()->constrained('agencies')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('plan_id')->nullable()->constrained('payment_plans')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('amount',30)->default(0);
            $table->string('stripe_string')->nullable();
            $table->string('subscription_id');
            $table->string('mode', 50);
            $table->string('invoice');
            $table->string('email', 50)->nullable();
            $table->string('name');
            $table->string('phone', 15)->nullable();
            $table->string('customer');
            $table->string('currency', 15);
            $table->string('payment_status', 25);
            $table->string('status', 25);
            $table->timestamps();
            $table->timestamp('expires_at')->nullable();
            $table->softDeletes();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agency_subscriptions');
    }
};
