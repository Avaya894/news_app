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
            'NewsUUID' => News::factory(),       
            'UserUUID' => User::factory(),
            'Description' => $this->faker->sentence(12),
            'Status' => 'On',
            'InsertPersonUUID' => null,
            'ModifyPersonUUID' => null,
            'InsertDate' => now(),
            'ModifyDate' => now(),
        ];
    }
}
