<?php

use App\Enums\CouponStatus;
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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('code');
            $table->float('value', 8, 2);
            $table->enum('value_type', ['fixed', 'percentage'])->default('fixed')->comment('fixed, percentage');
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->integer('usage_limit')->nullable();
            $table->integer('usage_count')->default(0);
            $table->json('required_trips')->nullable();
            $table->json('excluded_trips')->nullable();
            $table->float('max_amount', 8, 2)->nullable();
            $table->boolean('one_time_use')->default(false)->after('max_amount')->comment('Limit coupon to one-time use per user');
            $table->enum('status', CouponStatus::toArray())->default(CouponStatus::ACTIVE->value)->comment('active, inactive');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
