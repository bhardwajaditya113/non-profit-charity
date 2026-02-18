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
        Schema::create('fundraisers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('fundraiser_categories')->onDelete('set null');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description');
            $table->longText('description');
            $table->string('featured_photo');
            $table->decimal('goal_amount', 12, 2);
            $table->decimal('raised_amount', 12, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->date('end_date')->nullable();
            $table->string('beneficiary_name');
            $table->string('beneficiary_relation')->nullable();
            $table->string('beneficiary_photo')->nullable();
            $table->string('location')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->default('India');
            $table->enum('status', ['draft', 'pending', 'active', 'completed', 'rejected', 'cancelled'])->default('pending');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_urgent')->default(false);
            $table->boolean('is_verified')->default(false);
            $table->integer('views_count')->default(0);
            $table->integer('donors_count')->default(0);
            $table->integer('shares_count')->default(0);
            $table->text('rejection_reason')->nullable();
            $table->text('documents')->nullable(); // JSON array of document paths
            $table->text('bank_details')->nullable(); // JSON for bank account info
            $table->string('upi_id')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_featured']);
            $table->index(['category_id', 'status']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fundraisers');
    }
};
