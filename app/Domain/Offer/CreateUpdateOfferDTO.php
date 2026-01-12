<?php

namespace App\Domain\Offer;

class CreateUpdateOfferDTO
{
    public function __construct(
        public string $name,
        public string $slug,
        public ?string $image,
        public ?string $description,
        public OfferState $state,
    ) {}

    public static function fromArray(array $data, ?string $existingImage = null): self
    {
        return new self(
            name: $data['name'],
            slug: $data['slug'],
            image: $data['image'] ?? $existingImage,
            description: $data['description'] ?? null,
            state: OfferState::from($data['state']),
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'image' => $this->image,
            'description' => $this->description,
            'state' => $this->state->value,
        ];
    }
}
