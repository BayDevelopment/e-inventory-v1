<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'dayxcode@gmail.com'],
            [
                'name' => 'Bayudev',
                'username' => 'bayudev',
                'password' => 'password',
                'email_verified_at' => now(),
                'role' => 'admin',
                'is_active' => true,
            ]
        );
        User::updateOrCreate(
            ['email' => 'staffgudang@gmail.com'],
            [
                'name' => 'Staff Gudang',
                'username' => 'staffgudang',
                'password' => 'password',
                'email_verified_at' => now(),
                'role' => 'staff_gudang',
                'is_active' => true,
            ]
        );
    }
}
