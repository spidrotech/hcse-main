<?php

namespace Tests\Feature;

use App\Domain\Offer\OfferState;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create and authenticate a user for all tests
        $this->actingAs(User::factory()->create());
    }

    public function test_dashboard_filters_offers_by_name(): void
    {
        // Create test offers
        Offer::factory()->create(['name' => 'Offre Découverte']);
        Offer::factory()->create(['name' => 'Offre Premium']);
        Offer::factory()->create(['name' => 'Offre Basique']);

        // Filter by name
        $response = $this->get(route('dashboard', ['name' => 'Découverte']));

        $response->assertOk();
        $response->assertViewHas('offers');
        
        $offers = $response->viewData('offers');
        $this->assertCount(1, $offers);
        $this->assertEquals('Offre Découverte', $offers->first()->name);
    }

    public function test_dashboard_filters_offers_by_slug(): void
    {
        // Create test offers
        Offer::factory()->create(['name' => 'Offre Découverte', 'slug' => 'offre-decouverte']);
        Offer::factory()->create(['name' => 'Offre Premium', 'slug' => 'offre-premium']);

        // Filter by slug
        $response = $this->get(route('dashboard', ['slug' => 'decouverte']));

        $response->assertOk();
        $offers = $response->viewData('offers');
        $this->assertCount(1, $offers);
        $this->assertEquals('offre-decouverte', $offers->first()->slug);
    }

    public function test_dashboard_filters_offers_by_state(): void
    {
        // Create test offers with different states
        Offer::factory()->ofState(OfferState::PUBLISHED)->create(['name' => 'Published Offer']);
        Offer::factory()->ofState(OfferState::DRAFT)->create(['name' => 'Draft Offer']);
        Offer::factory()->ofState(OfferState::HIDDEN)->create(['name' => 'Hidden Offer']);

        // Filter by state
        $response = $this->get(route('dashboard', ['state' => 'published']));

        $response->assertOk();
        $offers = $response->viewData('offers');
        $this->assertCount(1, $offers);
        $this->assertEquals('published', $offers->first()->state);
    }

    public function test_dashboard_combines_multiple_filters(): void
    {
        // Create test offers
        Offer::factory()
            ->ofState(OfferState::PUBLISHED)
            ->create([
                'name' => 'Offre Découverte Premium',
                'slug' => 'offre-decouverte-premium'
            ]);
        Offer::factory()
            ->ofState(OfferState::PUBLISHED)
            ->create([
                'name' => 'Offre Découverte Basique',
                'slug' => 'offre-decouverte-basique'
            ]);
        Offer::factory()
            ->ofState(OfferState::DRAFT)
            ->create([
                'name' => 'Offre Découverte Draft',
                'slug' => 'offre-decouverte-draft'
            ]);

        // Filter by name and state
        $response = $this->get(route('dashboard', [
            'name' => 'Découverte',
            'state' => 'published'
        ]));

        $response->assertOk();
        $offers = $response->viewData('offers');
        $this->assertCount(2, $offers);
        
        // All should contain "Découverte" in name and be published
        foreach ($offers as $offer) {
            $this->assertStringContainsString('Découverte', $offer->name);
            $this->assertEquals('published', $offer->state);
        }
    }
}
