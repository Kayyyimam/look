<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        DB::table('categories')->insert([
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'icon' => '💻',
                'description' => 'Website development, web apps, and custom solutions',
                'order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mobile Development',
                'slug' => 'mobile-development',
                'icon' => '📱',
                'description' => 'iOS and Android app development',
                'order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'UI/UX Design',
                'slug' => 'ui-ux-design',
                'icon' => '🎨',
                'description' => 'User interface and experience design',
                'order' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Graphic Design',
                'slug' => 'graphic-design',
                'icon' => '✏️',
                'description' => 'Logo design, branding, and visual content',
                'order' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'icon' => '📈',
                'description' => 'SEO, social media, and online marketing',
                'order' => 5,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Content Writing',
                'slug' => 'content-writing',
                'icon' => '✍️',
                'description' => 'Blog posts, copywriting, and technical writing',
                'order' => 6,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->json('features')->nullable();
            $table->json('requirements')->nullable();
            $table->json('images')->nullable();
            $table->string('video_url')->nullable();
            $table->json('tags')->nullable();
            $table->enum('status', ['draft', 'active', 'paused', 'inactive'])->default('draft');
            $table->integer('views')->default(0);
            $table->integer('orders_in_queue')->default(0);
            $table->integer('total_orders')->default(0);
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('total_reviews')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id');
            $table->index('category_id');
            $table->index('status');
            $table->index(['status', 'category_id']);
        });

        Schema::create('service_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['basic', 'standard', 'premium']);
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->json('features')->nullable();
            $table->timestamps();
            $table->unique(['service_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_packages');
        Schema::dropIfExists('services');
        Schema::dropIfExists('categories');
    }
};
