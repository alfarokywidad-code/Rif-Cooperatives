<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@rifmarket.test'],
            [
                'name' => 'Rif Market Admin',
                'phone' => '0600000001',
                'password' => 'Password123!',
                'role' => 'admin',
                'is_approved' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@rifmarket.test'],
            [
                'name' => 'Demo Customer',
                'phone' => '0600000002',
                'password' => 'Password123!',
                'role' => 'customer',
                'is_approved' => true,
            ]
        );
    }
}

