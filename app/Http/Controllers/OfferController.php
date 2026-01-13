<?php

namespace App\Http\Controllers;

use App\Domain\Offer\OfferService;
use App\Domain\Offer\OfferState;
use App\Http\Requests\StoreOfferRequest;
use App\Http\Requests\UpdateOfferRequest;
use App\Models\Offer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class OfferController extends Controller
{
    public function __construct(private OfferService $service) {}

    public function create(): View
    {
        return view('offers.create', ['states' => OfferState::cases()]);
    }

    public function store(StoreOfferRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('dashboard')->with('success', 'Offre créée avec succès.');
    }

    public function edit(int $offerId): View
    {
        $offer = Offer::findOrFail($offerId);

        return view('offers.edit', [
            'offer' => $offer,
            'states' => OfferState::cases(),
        ]);
    }

    public function update(UpdateOfferRequest $request, int $offerId): RedirectResponse
    {
        $offer = Offer::findOrFail($offerId);
        $this->service->update($offer, $request->validated());

        return redirect()->route('dashboard')->with('success', 'Offre mise à jour avec succès.');
    }

    public function destroy(int $offerId): RedirectResponse
    {
        $offer = Offer::findOrFail($offerId);
        $this->service->delete($offer);

        return redirect()->route('dashboard')->with('success', 'Offre supprimée avec succès.');
    }

    public function show(int $offerId): View
    {
        $offer = Offer::with('products')->findOrFail($offerId);

        return view('offers.show', compact('offer'));
    }
}
