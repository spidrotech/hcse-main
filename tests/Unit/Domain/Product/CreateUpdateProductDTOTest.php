<?php

namespace Tests\Unit\Domain\Product;

use App\Domain\Product\CreateUpdateProductDTO;
use App\Domain\Product\ProductState;
use PHPUnit\Framework\TestCase;

class CreateUpdateProductDTOTest extends TestCase
{
    public function test_dto_from_array(): void
    {
        $data = [
            'name' => 'Test Product',
            'sku' => 'SKU123',
            'image' => 'product.jpg',
            'price' => 99.99,
            'state' => 'draft',
            'offer_id' => 1,
        ];

        $dto = CreateUpdateProductDTO::fromArray($data);

        $this->assertEquals('Test Product', $dto->name);
        $this->assertEquals('SKU123', $dto->sku);
        $this->assertEquals(99.99, $dto->price);
        $this->assertEquals(ProductState::DRAFT, $dto->state);
        $this->assertEquals(1, $dto->offerId);
    }

    public function test_dto_to_array(): void
    {
        $dto = new CreateUpdateProductDTO(
            name: 'Test',
            sku: 'SKU',
            image: 'test.jpg',
            price: 50.00,
            state: ProductState::PUBLISHED,
            offerId: 2,
        );

        $arr = $dto->toArray();

        $this->assertEquals('Test', $arr['name']);
        $this->assertEquals('SKU', $arr['sku']);
        $this->assertEquals('published', $arr['state']);
        $this->assertEquals(2, $arr['offer_id']);
    }
}
