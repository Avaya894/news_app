<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory(1)->create();

        User::create([
            'UserName' => 'admin',
            'Password' => 'password', 
            'Status' => 'On',
            'role' => 'admin',
            'UserUUID' => Str::uuid(),
            'InsertDate' => now(),
            'ModifyDate' => now(),
        ]);
    }
}
