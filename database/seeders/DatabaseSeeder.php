<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Reply;
use App\Models\Thread;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin
        Admin::create([
            'name' => 'Administrator',
            'email' => 'admin@elenians.com',
            'password' => Hash::make('password'),
        ]);

        // Create sample categories
        $categories = [
            ['name' => 'General Discussion', 'color' => '#3b82f6', 'description' => 'General topics and casual conversations'],
            ['name' => 'Technology', 'color' => '#8b5cf6', 'description' => 'Tech news, programming, and gadgets'],
            ['name' => 'Help & Support', 'color' => '#22c55e', 'description' => 'Get help with issues and questions'],
            ['name' => 'Announcements', 'color' => '#ef4444', 'description' => 'Important updates and announcements'],
            ['name' => 'Off-Topic', 'color' => '#f59e0b', 'description' => 'Casual off-topic discussions'],
        ];

        foreach ($categories as $index => $categoryData) {
            Category::create([
                ...$categoryData,
                'slug' => \Illuminate\Support\Str::slug($categoryData['name']),
                'sort_order' => $index,
            ]);
        }

        // Create sample threads with replies
        $categories = Category::all();
        
        foreach ($categories as $category) {
            // Create 5-10 threads per category
            $threadCount = rand(5, 10);
            
            for ($i = 0; $i < $threadCount; $i++) {
                $thread = Thread::factory()->create([
                    'category_id' => $category->id,
                ]);

                // Create 0-5 replies per thread
                $replyCount = rand(0, 5);
                
                for ($j = 0; $j < $replyCount; $j++) {
                    Reply::factory()->create([
                        'thread_id' => $thread->id,
                    ]);
                }

                // Update replies count
                $thread->updateRepliesCount();
            }
        }

        // Pin a few threads
        Thread::inRandomOrder()->limit(3)->update([
            'is_pinned' => true,
            'pinned_at' => now(),
        ]);
    }
}
