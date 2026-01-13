<?php

namespace Tests\Unit\Domain\Offer;

use App\Domain\Offer\CreateUpdateOfferDTO;
use App\Domain\Offer\OfferState;
use PHPUnit\Framework\TestCase;

class CreateUpdateOfferDTOTest extends TestCase
{
    public function test_dto_from_array(): void
    {
        $data = [
            'name' => 'Test Offer',
            'slug' => 'test-offer',
            'image' => 'test.jpg',
            'description' => 'Test',
            'state' => 'draft',
        ];

        $dto = CreateUpdateOfferDTO::fromArray($data);

        $this->assertEquals('Test Offer', $dto->name);
        $this->assertEquals('test-offer', $dto->slug);
        $this->assertEquals('test.jpg', $dto->image);
        $this->assertEquals('Test', $dto->description);
        $this->assertEquals(OfferState::DRAFT, $dto->state);
    }

    public function test_dto_to_array(): void
    {
        $dto = new CreateUpdateOfferDTO(
            name: 'Test',
            slug: 'test',
            image: 'test.jpg',
            description: 'Desc',
            state: OfferState::PUBLISHED,
        );

        $arr = $dto->toArray();

        $this->assertEquals('Test', $arr['name']);
        $this->assertEquals('published', $arr['state']);
    }

    public function test_dto_preserves_existing_image(): void
    {
        $data = [
            'name' => 'Test',
            'slug' => 'test',
            'description' => null,
            'state' => 'draft',
        ];

        $dto = CreateUpdateOfferDTO::fromArray($data, 'old.jpg');

        $this->assertEquals('old.jpg', $dto->image);
    }
}
