<?php

namespace App\Domain\Offer;

use App\Models\Offer;
use Illuminate\Support\Facades\Storage;

class OfferService
{
    public function __construct(private OfferRepository $repository) {}

    public function create(array $data): Offer
    {
        if (isset($data['image'])) {
            $data['image'] = $data['image']->store('offers', ['disk' => 'public']);
        }

        $dto = CreateUpdateOfferDTO::fromArray($data);
        return $this->repository->create($dto);
    }

    public function update(Offer $offer, array $data): Offer
    {
        if (isset($data['image'])) {
            if ($offer->image) {
                Storage::disk('public')->delete($offer->image);
            }
            $data['image'] = $data['image']->store('offers', ['disk' => 'public']);
        }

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

    public function getPublished()
    {
        return $this->repository->published();
    }
}
