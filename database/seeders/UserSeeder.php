<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user dengan role 'admin'
        User::create([
            'name' => 'Admin KSM',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        
        // Buat user dengan role 'warga'
        User::create([
            'name' => 'Warga KSM',
            'email' => 'warga@example.com',
            'password' => Hash::make('password'),
            'role' => 'warga',
        ]);
    }
}
