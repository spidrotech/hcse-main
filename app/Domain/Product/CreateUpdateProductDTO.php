<?php

namespace App\Domain\Product;

class CreateUpdateProductDTO
{
    public function __construct(
        public string $name,
        public string $sku,
        public ?string $image,
        public float $price,
        public ProductState $state,
        public ?int $offerId = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data, ?string $existingImage = null): self
    {
        return new self(
            name: $data['name'],
            sku: $data['sku'],
            image: $data['image'] ?? $existingImage,
            price: (float) $data['price'],
            state: ProductState::from($data['state']),
            offerId: $data['offer_id'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $arr = [
            'name' => $this->name,
            'sku' => $this->sku,
            'image' => $this->image,
            'price' => $this->price,
            'state' => $this->state->value,
        ];

        if ($this->offerId !== null) {
            $arr['offer_id'] = $this->offerId;
        }

        return $arr;
    }
}
