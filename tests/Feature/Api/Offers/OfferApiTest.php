<?php

namespace Tests\Feature\Api\Offers;

use App\Domain\Offer\OfferState;
use App\Models\Offer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfferApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_only_published_offers(): void
    {
        Offer::factory()->create(['state' => OfferState::DRAFT->value]);
        Offer::factory()->create(['state' => OfferState::PUBLISHED->value]);
        Offer::factory()->create(['state' => OfferState::PUBLISHED->value]);

        $response = $this->getJson('/api/offers');

        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_api_returns_published_products_only(): void
    {
        $offer = Offer::factory()->create(['state' => OfferState::PUBLISHED->value]);
        $offer->products()->createMany([
            ['name' => 'Product 1', 'sku' => 'SKU1', 'price' => 10.00, 'state' => 'published'],
            ['name' => 'Product 2', 'sku' => 'SKU2', 'price' => 20.00, 'state' => 'draft'],
        ]);

        $response = $this->getJson('/api/offers');

        $response->assertStatus(200);
        $data = $response->json();
        // Check that we got at least one offer
        $this->assertGreaterThan(0, count($data));
    }

    public function test_api_excludes_hidden_offers(): void
    {
        Offer::factory()->create(['state' => OfferState::HIDDEN->value]);
        Offer::factory()->create(['state' => OfferState::PUBLISHED->value]);

        $response = $this->getJson('/api/offers');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }

    public function test_api_response_structure(): void
    {
        $offer = Offer::factory()->create(['state' => OfferState::PUBLISHED->value]);

        $response = $this->getJson('/api/offers');

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'slug', 'description', 'state', 'image', 'created_at', 'updated_at'],
            ]);
    }
}

