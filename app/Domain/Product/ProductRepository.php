<?php

namespace App\Domain\Product;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class ProductRepository
{
    public function findById(int $id): ?Product
    {
        return Product::find($id);
    }

    public function findByIdOrFail(int $id): Product
    {
        return Product::findOrFail($id);
    }

    public function byOffer(int $offerId): ?Product
    {
        return Product::where('offer_id', $offerId)->latest()->first();
    }

    public function create(CreateUpdateProductDTO $dto): Product
    {
        return Product::create($dto->toArray());
    }

    public function update(Product $product, CreateUpdateProductDTO $dto): Product
    {
        $product->update($dto->toArray());
        return $product;
    }

    public function delete(Product $product): bool
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        return (bool) $product->delete();
    }
}
