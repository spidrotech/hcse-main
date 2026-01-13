<?php

namespace Database\Seeders;

use App\Domain\Product\ProductState;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed the products table with demo data.
     */
    public function run(): void
    {
        $offers = Offer::all();

        if ($offers->isEmpty()) {
            $this->command->warn('⚠️  Aucune offre trouvée. Exécutez d\'abord OfferSeeder.');
            return;
        }

        $productsData = [
            // Produits pour "Offre Découverte"
            'offre-decouverte' => [
                ['name' => 'Guide de démarrage', 'sku' => 'GUIDE-001', 'price' => 9.99, 'state' => 'published'],
                ['name' => 'Accès basique 1 mois', 'sku' => 'ACC-BASIC-1M', 'price' => 19.99, 'state' => 'published'],
                ['name' => 'Support email', 'sku' => 'SUP-EMAIL', 'price' => 0.00, 'state' => 'published'],
            ],
            // Produits pour "Pack Premium"
            'pack-premium' => [
                ['name' => 'Accès illimité 1 an', 'sku' => 'ACC-UNLIM-1Y', 'price' => 199.99, 'state' => 'published'],
                ['name' => 'Support prioritaire 24/7', 'sku' => 'SUP-PRIO', 'price' => 49.99, 'state' => 'published'],
                ['name' => 'Formation personnalisée', 'sku' => 'FORM-PERSO', 'price' => 149.99, 'state' => 'published'],
                ['name' => 'API Access', 'sku' => 'API-ACCESS', 'price' => 99.99, 'state' => 'published'],
                ['name' => 'Stockage cloud 100Go', 'sku' => 'CLOUD-100', 'price' => 29.99, 'state' => 'draft'],
            ],
            // Produits pour "Offre Entreprise"
            'offre-entreprise' => [
                ['name' => 'Licence multi-utilisateurs (50)', 'sku' => 'LIC-50', 'price' => 999.99, 'state' => 'published'],
                ['name' => 'Intégration SSO', 'sku' => 'SSO-INT', 'price' => 299.99, 'state' => 'published'],
                ['name' => 'Audit sécurité', 'sku' => 'AUDIT-SEC', 'price' => 499.99, 'state' => 'published'],
                ['name' => 'SLA 99.9%', 'sku' => 'SLA-999', 'price' => 199.99, 'state' => 'published'],
                ['name' => 'Formation équipe sur site', 'sku' => 'FORM-SITE', 'price' => 1499.99, 'state' => 'draft'],
            ],
            // Produits pour "Pack Étudiant"
            'pack-etudiant' => [
                ['name' => 'Accès ressources pédagogiques', 'sku' => 'RES-PEDA', 'price' => 4.99, 'state' => 'published'],
                ['name' => 'Exercices interactifs', 'sku' => 'EXO-INTER', 'price' => 9.99, 'state' => 'published'],
                ['name' => 'Certificat de complétion', 'sku' => 'CERT-COMP', 'price' => 14.99, 'state' => 'published'],
            ],
            // Produits pour "Offre Spéciale Été" (brouillon)
            'offre-speciale-ete' => [
                ['name' => 'Pack vacances', 'sku' => 'PACK-VAC', 'price' => 39.99, 'state' => 'draft'],
                ['name' => 'Bonus été', 'sku' => 'BONUS-ETE', 'price' => 19.99, 'state' => 'draft'],
            ],
            // Produits pour "Pack Famille" (masqué)
            'pack-famille' => [
                ['name' => 'Compte familial (5 membres)', 'sku' => 'FAM-5', 'price' => 79.99, 'state' => 'hidden'],
                ['name' => 'Contrôle parental', 'sku' => 'CTRL-PAR', 'price' => 9.99, 'state' => 'hidden'],
            ],
            // Produits pour "Offre Black Friday" (brouillon)
            'offre-black-friday' => [
                ['name' => 'Mega Bundle -50%', 'sku' => 'BF-MEGA', 'price' => 149.99, 'state' => 'draft'],
                ['name' => 'Flash Deal', 'sku' => 'BF-FLASH', 'price' => 29.99, 'state' => 'draft'],
                ['name' => 'Bonus fidélité', 'sku' => 'BF-FIDEL', 'price' => 0.00, 'state' => 'draft'],
            ],
        ];

        $totalProducts = 0;

        foreach ($productsData as $offerSlug => $products) {
            $offer = $offers->where('slug', $offerSlug)->first();

            if (!$offer) {
                continue;
            }

            foreach ($products as $productData) {
                Product::create([
                    'offer_id' => $offer->id,
                    'name' => $productData['name'],
                    'sku' => $productData['sku'],
                    'image' => 'products/' . strtolower(str_replace(' ', '-', $productData['name'])) . '.jpg',
                    'price' => $productData['price'],
                    'state' => $productData['state'],
                ]);
                $totalProducts++;
            }
        }

        $this->command->info("✅ {$totalProducts} produits créés avec différents états");
    }
}
