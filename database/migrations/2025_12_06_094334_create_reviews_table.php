<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('freelancer_id')->constrained('users')->onDelete('cascade');
            $table->tinyInteger('rating')->unsigned();
            $table->text('comment')->nullable();
            $table->tinyInteger('communication_rating')->unsigned()->nullable();
            $table->tinyInteger('service_quality_rating')->unsigned()->nullable();
            $table->tinyInteger('value_for_money_rating')->unsigned()->nullable();
            $table->boolean('would_recommend')->default(true);
            $table->text('freelancer_response')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_verified')->default(true);
            $table->text('moderation_notes')->nullable();
            $table->integer('helpful_count')->default(0);
            $table->timestamps();
            $table->index('service_id');
            $table->index('freelancer_id');
            $table->index('rating');
            $table->unique('order_id');
        });

        Schema::create('review_helpful_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->unique(['review_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_helpful_votes');
        Schema::dropIfExists('reviews');
    }
};
