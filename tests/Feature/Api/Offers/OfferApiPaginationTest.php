<?php

namespace Tests\Feature\Api\Offers;

use App\Domain\Offer\OfferState;
use App\Models\Offer;
use Tests\TestCase;

class OfferApiPaginationTest extends TestCase
{
    public function test_api_returns_paginated_offers(): void
    {
        Offer::factory(25)->ofState(OfferState::PUBLISHED)->create();

        $response = $this->getJson('/api/offers?per_page=10&page=1');

        $response->assertOk();
        $response->assertJsonStructure([
            'data',
            'links',
            'meta' => ['current_page', 'from', 'last_page', 'per_page', 'total'],
        ]);
        $this->assertCount(10, $response->json('data'));
    }

    public function test_api_respects_per_page_limit(): void
    {
        Offer::factory(25)->ofState(OfferState::PUBLISHED)->create();

        $response = $this->getJson('/api/offers?per_page=100');

        $response->assertOk();
        $this->assertLessThanOrEqual(100, count($response->json('data')));
    }

    public function test_api_filters_by_search(): void
    {
        Offer::factory()->ofState(OfferState::PUBLISHED)->create(['name' => 'Premium Package', 'slug' => 'premium-package']);
        Offer::factory()->ofState(OfferState::PUBLISHED)->create(['name' => 'Basic Plan', 'slug' => 'basic-plan']);

        $response = $this->getJson('/api/offers?search=premium');

        $response->assertOk();
        $data = $response->json('data');
        $this->assertEquals('Premium Package', $data[0]['name']);
    }

    public function test_api_sorts_by_field(): void
    {
        Offer::factory()->ofState(OfferState::PUBLISHED)->create(['name' => 'Zebra Offer']);
        Offer::factory()->ofState(OfferState::PUBLISHED)->create(['name' => 'Apple Offer']);

        $response = $this->getJson('/api/offers?sort=name&order=asc');

        $response->assertOk();
        $data = $response->json('data');
        $this->assertEquals('Apple Offer', $data[0]['name']);
        $this->assertEquals('Zebra Offer', $data[1]['name']);
    }

    public function test_api_excludes_unpublished_offers(): void
    {
        Offer::factory()->ofState(OfferState::PUBLISHED)->create();
        Offer::factory()->ofState(OfferState::DRAFT)->create();
        Offer::factory()->ofState(OfferState::HIDDEN)->create();

        $response = $this->getJson('/api/offers');

        $response->assertOk();
        $this->assertEquals(1, $response->json('meta.total'));
    }

    public function test_api_includes_published_products_only(): void
    {
        $offer = Offer::factory()->ofState(OfferState::PUBLISHED)->create();
        $offer->products()->createMany([
            ['name' => 'Product 1', 'sku' => 'PROD1', 'price' => 100, 'state' => 'published'],
            ['name' => 'Product 2', 'sku' => 'PROD2', 'price' => 200, 'state' => 'draft'],
        ]);

        $response = $this->getJson('/api/offers');

        $response->assertOk();
        $products = $response->json('data.0.products');
        $this->assertCount(1, $products);
        $this->assertEquals('Product 1', $products[0]['name']);
    }
}
