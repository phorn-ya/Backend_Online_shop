<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Default Admin User
        User::updateOrCreate(
            ['email' => 'yadmin@example.com'],
            [
                'name' => 'Shop Admin',
                'password' => Hash::make('yadmin123'),
                'role' => 'admin',
            ]
        );
    }

}
