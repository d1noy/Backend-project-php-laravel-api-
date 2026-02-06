<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Hash;

class AdminSeeder extends Seeder
{
    
    public function run(): void
    {
        User::query()->createOrFirst([
            'id' => 1,
            'email' => 'admin@edu.com',
            'password' => Hash::make('course2025'),
            'is_admin' => true
        ]);
    }
}
