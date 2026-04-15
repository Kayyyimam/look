<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Graphics & Design',
                'slug' => 'graphics-design',
                'description' => 'Logo design, branding, illustrations, and visual content',
                'icon' => '🎨',
                'order' => 1,
            ],
            [
                'name' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'description' => 'Social media, SEO, email marketing, and content strategy',
                'icon' => '📱',
                'order' => 2,
            ],
            [
                'name' => 'Writing & Content',
                'slug' => 'writing-content',
                'description' => 'Content writing, copywriting, articles, and translations',
                'icon' => '✍️',
                'order' => 3,
            ],
            [
                'name' => 'Video & Animation',
                'slug' => 'video-animation',
                'description' => 'Video editing, animation, intros, and motion graphics',
                'icon' => '🎬',
                'order' => 4,
            ],
            [
                'name' => 'Programming & Tech',
                'slug' => 'programming-tech',
                'description' => 'Web development, mobile apps, WordPress, and e-commerce',
                'icon' => '💻',
                'order' => 5,
            ],
            [
                'name' => 'Business Services',
                'slug' => 'business-services',
                'description' => 'Virtual assistance, data entry, project management',
                'icon' => '💼',
                'order' => 6,
            ],
            
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
