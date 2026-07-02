<?php

namespace Database\Seeders;

use App\Models\Evenement;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    
    public function run(): void
    {
        
        $admin = User::create([
            'nom' => 'Admin',
            'prenom' => 'User',
            'email' => 'admin@example.com',
            'telephone' => '+1234567890',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'actif' => true,
        ]);

        
        $user1 = User::create([
            'nom' => 'Dupont',
            'prenom' => 'Jean',
            'email' => 'jean@example.com',
            'telephone' => '+1111111111',
            'password' => Hash::make('password'),
            'role' => 'utilisateur',
            'actif' => true,
        ]);

        $user2 = User::create([
            'nom' => 'Martin',
            'prenom' => 'Marie',
            'email' => 'marie@example.com',
            'telephone' => '+2222222222',
            'password' => Hash::make('password'),
            'role' => 'utilisateur',
            'actif' => true,
        ]);

        $user3 = User::create([
            'nom' => 'Bernard',
            'prenom' => 'Pierre',
            'email' => 'pierre@example.com',
            'telephone' => '+3333333333',
            'password' => Hash::make('password'),
            'role' => 'utilisateur',
            'actif' => true,
        ]);
    }
}
