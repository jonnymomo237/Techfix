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
            $table->boolean('has_active_subscription')->default(false)->after('is_verified');
            $table->enum('subscription_status', ['none', 'active', 'expired', 'cancelled', 'pending'])->default('none')->after('has_active_subscription');
            $table->timestamp('last_subscription_date')->nullable()->after('subscription_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['has_active_subscription', 'subscription_status', 'last_subscription_date']);
        });
    }
};
