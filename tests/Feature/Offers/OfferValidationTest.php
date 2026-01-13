<?php

namespace Tests\Feature\Offers;

use App\Domain\Offer\OfferState;
use App\Models\Offer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OfferValidationTest extends TestCase
{
    public function test_store_offer_validates_required_fields(): void
    {
        $response = $this->post('/offers', []);

        $response->assertSessionHasErrors(['name', 'slug', 'state']);
    }

    public function test_store_offer_validates_slug_format(): void
    {
        $response = $this->post('/offers', [
            'name' => 'Test Offer',
            'slug' => 'Invalid SLUG!',
            'state' => OfferState::DRAFT->value,
        ]);

        $response->assertSessionHasErrors(['slug']);
    }

    public function test_store_offer_validates_unique_name(): void
    {
        Offer::factory()->create(['name' => 'Existing Offer']);

        $response = $this->post('/offers', [
            'name' => 'Existing Offer',
            'slug' => 'unique-slug',
            'state' => OfferState::DRAFT->value,
        ]);

        $response->assertSessionHasErrors(['name']);
    }

    public function test_store_offer_validates_image_type(): void
    {
        Storage::fake('public');

        $response = $this->post('/offers', [
            'name' => 'Test Offer',
            'slug' => 'test-offer',
            'image' => UploadedFile::fake()->create('document.pdf', 100),
            'state' => OfferState::DRAFT->value,
        ]);

        $response->assertSessionHasErrors(['image']);
    }

    public function test_store_offer_validates_image_size(): void
    {
        Storage::fake('public');

        $response = $this->post('/offers', [
            'name' => 'Test Offer',
            'slug' => 'test-offer',
            'image' => UploadedFile::fake()->image('test.jpg')->size(6000), // 6 MB, max 5 MB
            'state' => OfferState::DRAFT->value,
        ]);

        $response->assertSessionHasErrors(['image']);
    }

    public function test_update_offer_validates_unique_slug_ignoring_self(): void
    {
        $offer1 = Offer::factory()->create(['slug' => 'offer-1']);
        $offer2 = Offer::factory()->create(['slug' => 'offer-2']);

        $response = $this->put("/offers/{$offer2->id}", [
            'name' => 'Updated Offer',
            'slug' => 'offer-1',
            'state' => OfferState::DRAFT->value,
        ]);

        $response->assertSessionHasErrors(['slug']);
    }

    public function test_store_offer_shows_localized_error_messages(): void
    {
        $response = $this->post('/offers', [
            'name' => 'A',
            'slug' => 'a',
            'state' => 'invalid',
        ]);

        $errors = $response->sessionErrors();
        $this->assertStringContainsString('doit contenir', $errors->first('name'));
    }
}
