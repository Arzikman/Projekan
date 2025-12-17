<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $adminUser = User::where('email', 'admin@example.com')->first();
        if (is_null($adminUser)) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]);
            Log::info('User admin berhasil dibuat.');
        } else {
            Log::info('User admin (admin@example.com) sudah ada, tidak dibuat ulang.'); // Opsional: log pesan
        }    
        }
    }
