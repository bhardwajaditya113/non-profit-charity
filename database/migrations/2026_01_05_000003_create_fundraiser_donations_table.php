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
        Schema::create('fundraiser_donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fundraiser_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('donor_name');
            $table->string('donor_email');
            $table->string('donor_phone')->nullable();
            $table->decimal('amount', 12, 2);
            $table->decimal('platform_fee', 10, 2)->default(0);
            $table->decimal('payment_gateway_fee', 10, 2)->default(0);
            $table->decimal('net_amount', 12, 2);
            $table->string('currency', 10)->default('INR');
            $table->string('payment_id');
            $table->string('payment_method'); // PayPal, Stripe, Razorpay, UPI
            $table->string('payment_status')->default('pending');
            $table->text('message')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('is_recurring')->default(false);
            $table->string('recurring_interval')->nullable(); // monthly, quarterly, yearly
            $table->string('subscription_id')->nullable();
            $table->json('payment_details')->nullable();
            $table->string('pan_number')->nullable();
            $table->boolean('tax_receipt_sent')->default(false);
            $table->timestamp('tax_receipt_sent_at')->nullable();
            $table->timestamps();

            $table->index(['fundraiser_id', 'payment_status']);
            $table->index('user_id');
            $table->index('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fundraiser_donations');
    }
};
