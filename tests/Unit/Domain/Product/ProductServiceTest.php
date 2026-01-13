<?php

namespace Tests\Unit\Domain\Product;

use App\Domain\Product\ProductService;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductServiceTest extends TestCase
{
    use RefreshDatabase;

    private ProductService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(ProductService::class);
        Storage::fake('public');
    }

    public function test_create_product_with_image(): void
    {
        $offer = Offer::factory()->create();
        $file = UploadedFile::fake()->image('product.jpg');

        $product = $this->service->create([
            'name' => 'Test Product',
            'sku' => 'SKU123',
            'image' => $file,
            'price' => 99.99,
            'state' => 'draft',
            'offer_id' => $offer->id,
        ]);

        $this->assertInstanceOf(Product::class, $product);
        $this->assertEquals('Test Product', $product->name);
        $this->assertEquals('SKU123', $product->sku);
        $this->assertEquals(99.99, $product->price);
        $this->assertDatabaseHas('products', ['sku' => 'SKU123']);
    }

    public function test_update_product_keeps_image_if_not_provided(): void
    {
        $product = Product::factory()->create(['image' => 'old.jpg']);

        $this->service->update($product, [
            'name' => 'Updated',
            'sku' => $product->sku,
            'price' => 50.00,
            'state' => 'published',
        ]);

        $product->refresh();
        $this->assertEquals('Updated', $product->name);
        $this->assertEquals('old.jpg', $product->image);
    }

    public function test_delete_product(): void
    {
        $product = Product::factory()->create();
        $productId = $product->id;

        $this->service->delete($product);

        $this->assertDatabaseMissing('products', ['id' => $productId]);
    }
}
