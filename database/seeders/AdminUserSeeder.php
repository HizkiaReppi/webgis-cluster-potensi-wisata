<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tomohon.go.id'],
            [
                'name' => 'Administrator',
                'email' => 'admin@tomohon.go.id',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'investor@example.com'],
            [
                'name' => 'Demo Investor',
                'email' => 'investor@example.com',
                'password' => bcrypt('investor123'),
                'role' => 'investor',
            ]
        );
    }
}
