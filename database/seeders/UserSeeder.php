<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'adminkai@gmail.com'],
            [
                'name' => 'Admin KAI',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );
    }
}
