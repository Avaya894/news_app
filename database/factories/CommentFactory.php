<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\News>
 */
class CommentFactory extends Factory
{
    
   protected $model = Comment::class;

    public function definition(): array
    {
        return [
            'CommentUUID' => Str::uuid(),
            'news_id' => News::factory(),       
            'user_id' => User::factory(),
            'description' => $this->faker->sentence(12),
            'status' => 'On',
            'insert_by' => null,
            'modified_by' => null,
            'created_at' => now(),
            'modified_at' => now(),
        ];
    }
}
