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
        Schema::create('recurring_donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->morphs('donatable'); // Can be for cause, fundraiser, or general
            $table->decimal('amount', 12, 2);
            $table->string('currency', 10)->default('INR');
            $table->enum('interval', ['weekly', 'monthly', 'quarterly', 'yearly'])->default('monthly');
            $table->string('payment_method'); // Stripe, Razorpay
            $table->string('subscription_id');
            $table->string('customer_id')->nullable();
            $table->enum('status', ['active', 'paused', 'cancelled', 'failed'])->default('active');
            $table->date('next_billing_date');
            $table->date('last_billing_date')->nullable();
            $table->integer('total_donations')->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('paused_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('subscription_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recurring_donations');
    }
};
