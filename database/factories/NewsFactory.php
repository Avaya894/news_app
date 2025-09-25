<?php

namespace Database\Factories;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\News>
 */
class NewsFactory extends Factory
{
    
    protected $model = News::class;

    public function definition(): array
    {
        return [
            'news_id' => Str::uuid(),
            'title' => $this->faker->sentence(6),          
            'description' => $this->faker->paragraph(),  
            'status' => 'On',
            'publish' => 'Unpublished',
            'user_id' => User::factory(),            
            'insert_by' => null,
            'modified_by' => null,
            'created_at' => now(),
            'modified_at' => now(),
        ];
    }
}
