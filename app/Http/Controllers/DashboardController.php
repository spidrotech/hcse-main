<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function show(Request $request): View
    {
        // Construire la requête de base avec les colonnes essentielles
        $query = Offer::query();

        if ($request->state) {
            $query = $query->ofState($request->state);
        }

        if ($request->name) {
            $query = $query->where('name', 'like', "%{$request->name}%");
        }

        if ($request->slug) {
            $query = $query->where('slug', 'like', "%{$request->slug}%");
        }

        // Paginer avec les colonnes essentielles
        $offers = $query->select('id', 'name', 'slug', 'description', 'image', 'state', 'created_at', 'updated_at')
                       ->orderBy('created_at', 'desc')
                       ->paginate(5);

        return view('dashboard', ['offers' => $offers]);
    }
}
