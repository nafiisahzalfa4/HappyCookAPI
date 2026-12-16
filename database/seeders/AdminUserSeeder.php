<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@happycook.test'],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('AdminHappyCook123!'),
                'role' => 'admin',
            ]
        );
    }
}