<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Créer un utilisateur de test pour l'administration
        User::factory()->create([
            'name' => 'Admin Demo',
            'email' => 'admin@demo.com',
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->command->info('✅ 2 utilisateurs créés (admin@demo.com / test@example.com)');

        // Seeder les offres et produits
        $this->call([
            OfferSeeder::class,
            ProductSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->info('🎉 Base de données prête avec données de démonstration !');
        $this->command->info('   Connectez-vous avec: admin@demo.com / password');
    }
}
