<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'super admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'superadmin'
        ]);

        User::create([
            'name' => 'penulis a',
            'email' => 'penulis@example.com',
            'password' => Hash::make('penulis123'),
            'role' => 'penulis',
        ]);
    }
}
