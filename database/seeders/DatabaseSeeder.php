<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\ProductSeeder; // <-- CECI EST L'IMPORTATION DE VOTRE SEEDER DE PRODUITS

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crée un utilisateur de test
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        
        // Appelle la liste des seeders de l'application.
        $this->call([
            ProductSeeder::class, // <-- CET APPEL EST DÉSORMAIS ACTIF
        ]);
    }
}