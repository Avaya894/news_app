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
            'Title' => 'Test News from Factory',
            'Description' => 'This is the test news from the factory',
            'Status' => 'On',
            'Publish' => 'Unpublished',
            'UserUUID' => User::factory()->create()->UserUUID,
            'InsertPersonUUID' => null,
            'ModifyPersonUUID' => null,
            'InsertDate' => now(),
            'ModifyDate' => now(),
        ]);

        Comment::factory(2)->create([
            'NewsUUID' => $news->NewsUUID,
            'UserUUID' => User::factory()->create()->UserUUID,
        ]);
    }


}
