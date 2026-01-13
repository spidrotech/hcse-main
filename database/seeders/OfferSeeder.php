<?php

namespace Database\Seeders;

use App\Domain\Offer\OfferState;
use App\Models\Offer;
use Illuminate\Database\Seeder;

class OfferSeeder extends Seeder
{
    /**
     * Seed the offers table with demo data.
     */
    public function run(): void
    {
        $offers = [
            [
                'name' => 'Offre Découverte',
                'slug' => 'offre-decouverte',
                'description' => 'Une offre parfaite pour découvrir nos services. Idéale pour les nouveaux clients souhaitant tester notre plateforme.',
                'image' => '/storage/offers/offre-decouverte.svg',
                'state' => OfferState::PUBLISHED->value,
            ],
            [
                'name' => 'Pack Premium',
                'slug' => 'pack-premium',
                'description' => 'Notre pack premium avec tous les avantages inclus. Accès illimité à toutes les fonctionnalités.',
                'image' => '/storage/offers/pack-premium.svg',
                'state' => OfferState::PUBLISHED->value,
            ],
            [
                'name' => 'Offre Entreprise',
                'slug' => 'offre-entreprise',
                'description' => 'Solution adaptée aux besoins des entreprises. Support dédié et fonctionnalités avancées.',
                'image' => '/storage/offers/offre-entreprise.svg',
                'state' => OfferState::PUBLISHED->value,
            ],
            [
                'name' => 'Pack Étudiant',
                'slug' => 'pack-etudiant',
                'description' => 'Tarif préférentiel pour les étudiants. Accès à toutes les ressources pédagogiques.',
                'image' => '/storage/offers/pack-etudiant.svg',
                'state' => OfferState::PUBLISHED->value,
            ],
            [
                'name' => 'Offre Spéciale Été',
                'slug' => 'offre-speciale-ete',
                'description' => 'Offre limitée pour la saison estivale. Profitez de réductions exceptionnelles.',
                'image' => '/storage/offers/offre-ete.svg',
                'state' => OfferState::DRAFT->value,
            ],
            [
                'name' => 'Pack Famille',
                'slug' => 'pack-famille',
                'description' => 'Offre groupée pour toute la famille. Jusqu\'à 5 comptes inclus.',
                'image' => '/storage/offers/pack-famille.svg',
                'state' => OfferState::HIDDEN->value,
            ],
            [
                'name' => 'Offre Black Friday',
                'slug' => 'offre-black-friday',
                'description' => 'Offre exceptionnelle Black Friday. -50% sur tous les produits.',
                'image' => '/storage/offers/black-friday.svg',
                'state' => OfferState::DRAFT->value,
            ],
        ];

        foreach ($offers as $offer) {
            Offer::create($offer);
        }

        $this->command->info('✅ 7 offres créées (4 publiées, 2 brouillons, 1 masquée)');
    }
}
