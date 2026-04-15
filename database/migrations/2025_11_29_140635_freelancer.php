<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('freelancer_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('professional_title')->nullable();
            $table->text('description')->nullable();
            $table->json('skills')->nullable();
            $table->string('location')->nullable();
            $table->json('languages')->nullable();
            $table->string('profile_image')->nullable();

            $table->json('portfolio_links')->nullable();
            $table->text('education')->nullable();
            $table->text('work_experience')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');

            $table->enum('verification_status', ['unverified', 'pending', 'verified', 'rejected'])->default('unverified');
            $table->text('verification_notes')->nullable();
            $table->timestamp('verified_at')->nullable();

            $table->string('id_document')->nullable();
            $table->string('proof_of_address')->nullable();

            $table->decimal('rating', 3, 2)->default(0.00);
            $table->integer('total_reviews')->default(0);
            $table->integer('total_orders')->default(0);
            $table->integer('completed_orders')->default(0);
            $table->integer('cancelled_orders')->default(0);

            $table->decimal('total_earnings', 12, 2)->default(0.00);
            $table->decimal('available_balance', 12, 2)->default(0.00);
            $table->decimal('pending_balance', 12, 2)->default(0.00);

            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();

            $table->boolean('is_available')->default(true);
            $table->text('unavailable_reason')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('freelancer_profiles');
    }
};
