<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DefaultUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@mail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('123456'),
                'role_id' => 1,
            ]
        );

        // User biasa
        User::updateOrCreate(
            ['email' => 'user@mail.com'],
            [
                'name' => 'User Biasa',
                'password' => Hash::make('123456'),
                'role_id' => 2,
            ]
        );
    }
}
