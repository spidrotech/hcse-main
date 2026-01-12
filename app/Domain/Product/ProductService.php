<?php

namespace App\Domain\Product;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function __construct(private ProductRepository $repository) {}

    public function create(array $data): Product
    {
        if (isset($data['image'])) {
            $data['image'] = $data['image']->store('products', ['disk' => 'public']);
        }

        $dto = CreateUpdateProductDTO::fromArray($data);
        return $this->repository->create($dto);
    }

    public function update(Product $product, array $data): Product
    {
        if (isset($data['image'])) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $data['image']->store('products', ['disk' => 'public']);
        }

        $dto = CreateUpdateProductDTO::fromArray($data, $product->image);
        return $this->repository->update($product, $dto);
    }

    public function delete(Product $product): bool
    {
        return $this->repository->delete($product);
    }
}
