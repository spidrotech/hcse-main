<?php

namespace App\Domain\Offer;

use App\Models\Offer;
use Illuminate\Database\Eloquent\Collection;

class OfferRepository
{
    public function findById(int $id): ?Offer
    {
        return Offer::find($id);
    }

    public function findByIdOrFail(int $id): Offer
    {
        return Offer::findOrFail($id);
    }

    public function findBySlug(string $slug): ?Offer
    {
        return Offer::where('slug', $slug)->first();
    }

    /**
     * @return Collection<int, Offer>
     */
    public function published(): Collection
    {
        return Offer::ofState('published')->with('products')->get();
    }
    
    /**
     * @return Collection<int, Offer>
     */
    public function all(): Collection
    {
        return Offer::all();
    }

    public function create(CreateUpdateOfferDTO $dto): Offer
    {
        return Offer::create($dto->toArray());
    }

    public function update(Offer $offer, CreateUpdateOfferDTO $dto): Offer
    {
        $offer->update($dto->toArray());
        return $offer;
    }

    public function delete(Offer $offer): bool
    {
        return (bool) $offer->delete();
    }
}
