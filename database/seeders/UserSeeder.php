<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun admin jastip
        User::create([
            'name' => 'Admin Jastip',
            'email' => 'admin@jastip.com',
            'password' => Hash::make('admin123'), // Passwordnya adalah: admin123
        ]);
    }
}