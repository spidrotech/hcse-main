<?php

namespace App\Http\Controllers;

use App\Domain\Product\ProductService;
use App\Domain\Product\ProductState;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private ProductService $service) {}

    public function index(string $offerId): View
    {
        $offer = Offer::findOrFail($offerId);
        $products = Product::where('offer_id', $offerId)->latest()->get();
        return view('products.index', compact('offer', 'products'));
    }

    public function create(string $offerId): View
    {
        $offer = Offer::findOrFail($offerId);
        return view('products.create', [
            'offer' => $offer,
            'states' => ProductState::cases(),
        ]);
    }

    public function store(Request $request, string $offerId): RedirectResponse
    {
        $offer = Offer::findOrFail($offerId);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:255', 'unique:products,sku'],
            'image' => ['required', 'file'],
            'price' => ['required', 'numeric', 'min:0'],
            'state' => ['required', 'in:' . implode(',', ProductState::values())],
        ]);

        $data['offer_id'] = $offer->id;
        $this->service->create($data);

        return redirect()
            ->route('offers.products.index', $offer->id)
            ->with('status', 'Produit créé avec succès.');
    }

    public function edit(string $offerId, string $productId): View
    {
        $offer = Offer::findOrFail($offerId);
        $product = $offer->products()->findOrFail($productId);
        return view('products.edit', [
            'offer' => $offer,
            'product' => $product,
            'states' => ProductState::cases(),
        ]);
    }

    public function update(Request $request, string $offerId, string $productId): RedirectResponse
    {
        $offer = Offer::findOrFail($offerId);
        $product = $offer->products()->findOrFail($productId);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:255', 'unique:products,sku,' . $product->id],
            'image' => ['nullable', 'file'],
            'price' => ['required', 'numeric', 'min:0'],
            'state' => ['required', 'in:' . implode(',', ProductState::values())],
        ]);

        $this->service->update($product, $data);

        return redirect()
            ->route('offers.products.index', $offer->id)
            ->with('status', 'Produit mis à jour avec succès.');
    }

    public function destroy(string $offerId, string $productId): RedirectResponse
    {
        $offer = Offer::findOrFail($offerId);
        $product = $offer->products()->findOrFail($productId);
        $this->service->delete($product);

        return redirect()
            ->route('offers.products.index', $offer->id)
            ->with('status', 'Produit supprimé avec succès.');
    }
}
