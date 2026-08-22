<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@group-astrani.com'],
            [
                'name' => 'Admin Astrani',
                'firstname' => 'Admin',
                'lastname' => 'Astrani',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'AstraniAdmin2026!')), // Utilise le .env pour la prod
                'phone' => '0000000000',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // Si l'utilisateur existait déjà mais n'était pas admin, on le met à jour
        if (!$admin->is_admin) {
            $admin->update(['is_admin' => true]);
        }
    }
}
