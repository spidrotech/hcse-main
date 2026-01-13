<?php

namespace Tests\Unit\Domain\Offer;

use App\Domain\Offer\OfferService;
use App\Models\Offer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OfferServiceTest extends TestCase
{
    use RefreshDatabase;

    private OfferService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(OfferService::class);
        Storage::fake('public');
    }

    public function test_create_offer_with_image(): void
    {
        $file = UploadedFile::fake()->image('test.jpg');

        $offer = $this->service->create([
            'name' => 'Test Offer',
            'slug' => 'test-offer',
            'image' => $file,
            'description' => 'Test',
            'state' => 'draft',
        ]);

        $this->assertInstanceOf(Offer::class, $offer);
        $this->assertEquals('Test Offer', $offer->name);
        $this->assertEquals('test-offer', $offer->slug);
        $this->assertEquals('draft', $offer->state);
        $this->assertDatabaseHas('offers', ['slug' => 'test-offer']);
    }

    public function test_update_offer_keeps_image_if_not_provided(): void
    {
        $offer = Offer::factory()->create(['image' => 'old.jpg']);

        $this->service->update($offer, [
            'name' => 'Updated',
            'slug' => 'updated',
            'description' => null,
            'state' => 'published',
        ]);

        $offer->refresh();
        $this->assertEquals('Updated', $offer->name);
        $this->assertEquals('old.jpg', $offer->image);
    }

    public function test_delete_offer(): void
    {
        $offer = Offer::factory()->create();
        $offerId = $offer->id;

        $this->service->delete($offer);

        $this->assertDatabaseMissing('offers', ['id' => $offerId]);
    }

    public function test_get_published_offers(): void
    {
        Offer::factory(2)->create(['state' => 'draft']);
        Offer::factory(3)->create(['state' => 'published']);

        $published = $this->service->getPublished();

        $this->assertCount(3, $published);
        $published->each(fn (Offer $o) => $this->assertEquals('published', $o->state));
    }
}
