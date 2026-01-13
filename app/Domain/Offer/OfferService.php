<?php

namespace App\Domain\Offer;

use App\Models\Offer;
use Illuminate\Support\Facades\Storage;

class OfferService
{
    public function __construct(private OfferRepository $repository) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Offer
    {
        if (isset($data['image'])) {
            $data['image'] = $data['image']->store('offers', ['disk' => 'public']);
        }

        /** @var array{name: string, slug: string, image?: string|null, description?: string|null, state: int|string} $data */
        $dto = CreateUpdateOfferDTO::fromArray($data);

        return $this->repository->create($dto);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Offer $offer, array $data): Offer
    {
        if (isset($data['image'])) {
            if ($offer->image) {
                Storage::disk('public')->delete($offer->image);
            }
            $data['image'] = $data['image']->store('offers', ['disk' => 'public']);
        }

        // Préserver la description existante si elle n'est pas fournie
        if (!isset($data['description']) || $data['description'] === null) {
            $data['description'] = $offer->description;
        }

        /** @var array{name: string, slug: string, image?: string|null, description?: string|null, state: int|string} $data */
        $dto = CreateUpdateOfferDTO::fromArray($data, $offer->image);

        return $this->repository->update($offer, $dto);
    }

    public function delete(Offer $offer): bool
    {
        if ($offer->image) {
            Storage::disk('public')->delete($offer->image);
        }

        return $this->repository->delete($offer);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, Offer>
     */
    public function getPublished()
    {
        return $this->repository->published();
    }
}
