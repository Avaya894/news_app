<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        News::factory(5)
            ->has(Comment::factory()->count(3))
            ->create();

        $news = News::create([
            'title' => 'Test News from Factory',
            'description' => 'This is the test news from the factory',
            'status' => 'On',
            'publish' => 'Unpublished',
            'user_id' => User::factory()->create()->user_id,
            'insert_by' => null,
            'modified_by' => null,
            'created_at' => now(),
            'modified_at' => now(),
        ]);

        Comment::factory(2)->create([
            'news_id' => $news->news_id,
            'user_id' => User::factory()->create()->user_id,
        ]);
    }


}
