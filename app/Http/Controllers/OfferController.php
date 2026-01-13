<?php

namespace App\Http\Controllers;

use App\Domain\Offer\OfferService;
use App\Domain\Offer\OfferState;
use App\Models\Offer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function __construct(private OfferService $service) {}

    public function create(): View
    {
        return view('offers.create', ['states' => OfferState::cases()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->service->create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:offers,slug'],
            'image' => ['required', 'image'],
            'description' => ['nullable', 'string', 'max:255'],
            'state' => ['required', 'string', 'in:' . implode(',', OfferState::values())],
        ]));

        return redirect()->route('dashboard');
    }

    public function edit(int $offerId): View
    {
        $offer = Offer::findOrFail($offerId);
        return view('offers.edit', [
            'offer' => $offer,
            'states' => OfferState::cases(),
        ]);
    }

    public function update(Request $request, int $offerId): RedirectResponse
    {
        $offer = Offer::findOrFail($offerId);

        $this->service->update($offer, $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image'],
            'description' => ['nullable', 'string', 'max:255'],
            'state' => ['required', 'string', 'in:' . implode(',', OfferState::values())],
        ]));

        return redirect()->route('dashboard');
    }

    public function destroy(int $offerId): RedirectResponse
    {
        $offer = Offer::findOrFail($offerId);
        $this->service->delete($offer);

        return redirect()->route('dashboard');
    }

    public function show(int $offerId): View
    {
        $offer = Offer::findOrFail($offerId);
        return view('offers.show', compact('offer'));
    }
}
