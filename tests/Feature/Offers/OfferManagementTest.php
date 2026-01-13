<?php

namespace Tests\Feature\Offers;

use App\Domain\Offer\OfferState;
use App\Models\Offer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OfferManagementTest extends TestCase
{
    use RefreshDatabase;
    use WithoutMiddleware;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->user = User::factory()->create();
    }

    private function actingAsUser()
    {
        return $this->actingAs($this->user);
    }

    public function test_create_offer_view_is_accessible(): void
    {
        $response = $this->actingAsUser()->get(route('offers.create'));

        $response->assertStatus(200);
        $response->assertViewIs('offers.create');
        $response->assertViewHas('states');
    }

    public function test_store_offer_with_valid_data(): void
    {
        $file = UploadedFile::fake()->image('offer.jpg');

        $response = $this->actingAsUser()->post(route('offers.store'), [
            'name' => 'New Offer',
            'slug' => 'new-offer',
            'image' => $file,
            'description' => 'Test description',
            'state' => OfferState::DRAFT->value,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('offers', [
            'name' => 'New Offer',
            'slug' => 'new-offer',
            'state' => OfferState::DRAFT->value,
        ]);
    }

    public function test_store_offer_fails_with_duplicate_slug(): void
    {
        Offer::factory()->create(['slug' => 'existing-slug']);
        $file = UploadedFile::fake()->image('offer.jpg');

        $response = $this->actingAsUser()->post(route('offers.store'), [
            'name' => 'New Offer',
            'slug' => 'existing-slug',
            'image' => $file,
            'state' => OfferState::DRAFT->value,
        ]);

        $response->assertSessionHasErrors('slug');
    }

    public function test_store_offer_fails_without_required_fields(): void
    {
        $response = $this->actingAsUser()->post(route('offers.store'), [
            'name' => 'Incomplete Offer',
        ]);

        $response->assertSessionHasErrors(['slug', 'image', 'state']);
    }

    public function test_edit_offer_view_shows_offer_data(): void
    {
        $offer = Offer::factory()->create();

        $response = $this->actingAsUser()->get(route('offers.edit', $offer->id));

        $response->assertStatus(200);
        $response->assertViewIs('offers.edit');
        $response->assertViewHas('offer', $offer);
    }

    public function test_update_offer_with_valid_data(): void
    {
        $offer = Offer::factory()->create(['state' => OfferState::DRAFT->value]);

        $response = $this->actingAsUser()->put(route('offers.update', $offer->id), [
            'name' => 'Updated Name',
            'slug' => 'updated-slug',
            'description' => 'Updated description',
            'state' => OfferState::PUBLISHED->value,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('offers', [
            'id' => $offer->id,
            'name' => 'Updated Name',
            'state' => OfferState::PUBLISHED->value,
        ]);
    }

    public function test_update_offer_with_new_image(): void
    {
        $offer = Offer::factory()->create();
        $newFile = UploadedFile::fake()->image('new.jpg');

        $response = $this->actingAsUser()->put(route('offers.update', $offer->id), [
            'name' => $offer->name,
            'slug' => $offer->slug,
            'image' => $newFile,
            'state' => $offer->state,
        ]);

        $response->assertRedirect();
        $offer->refresh();
        $this->assertNotNull($offer->image);
    }

    public function test_delete_offer(): void
    {
        $offer = Offer::factory()->create();

        $response = $this->actingAsUser()->delete(route('offers.destroy', $offer->id));

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseMissing('offers', ['id' => $offer->id]);
    }

    public function test_show_offer_displays_offer_details(): void
    {
        $offer = Offer::factory()->has(Product::factory()->count(2), 'products')->create();

        $response = $this->actingAsUser()->get(route('offers.show', $offer->id));

        $response->assertStatus(200);
        $response->assertViewIs('offers.show');
        $response->assertViewHas('offer', $offer);
    }
}
