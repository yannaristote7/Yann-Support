<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Vérifie si l'admin existe déjà
        if (!User::where('email', 'admin@yams.local')->exists()) {
            User::create([
                'name' => 'Juste Mikala',
                'email' => 'admin@yams.local',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]);
        }
    }
}
