<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Inventaris',
            'username' => 'admin@inventaris.com',
            'email' => 'admin@inventaris.com',
            'password' => Hash::make('password'),
        ]);
    }
}
