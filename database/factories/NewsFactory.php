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
            'NewsUUID' => Str::uuid(),
            'Title' => $this->faker->sentence(6),          
            'Description' => $this->faker->paragraph(),  
            'Status' => 'On',
            'Publish' => 'Unpublished',
            'UserUUID' => User::factory(),            
            'InsertPersonUUID' => null,
            'ModifyPersonUUID' => null,
            'InsertDate' => now(),
            'ModifyDate' => now(),
        ];
    }
}
