<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'full_name' => 'Admin User',
                'phone' => '081234567890',
                'email' => 'admin@mail.com',
                'password' => Hash::make('password123'),
                'role_id' => 1, // admin
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'full_name' => 'Buyer User',
                'phone' => '081234567891',
                'email' => 'buyer@mail.com',
                'password' => Hash::make('password123'),
                'role_id' => 2, // buyer
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'full_name' => 'Owner User',
                'phone' => '081234567892',
                'email' => 'owner@mail.com',
                'password' => Hash::make('password123'),
                'role_id' => 3, // owner
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
