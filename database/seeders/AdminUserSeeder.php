<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@techfix.com'],
            [
                'name' => 'TechFix Admin',
                'first_name' => 'TechFix',
                'last_name' => 'Admin',
                'phone' => null,
                'role' => 'admin',
                'password' => Hash::make('Admin@TechFix2024'),
                'is_verified' => true,
                'is_suspended' => false,
                'is_blocked' => false,
            ]
        );
    }
}
