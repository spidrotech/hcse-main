<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OfferWithProductsResource;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OfferController extends Controller
{
    /**
     * Liste paginée des offres publiées avec filtrage et tri.
     *
     * @param Request $request Paramètres de pagination, filtrage et tri
     * @return AnonymousResourceCollection
     * 
     * Query parameters:
     * - page: int (par défaut 1)
     * - per_page: int (par défaut 15, max 100)
     * - sort: string (name, created_at, updated_at; par défaut created_at)
     * - order: string (asc, desc; par défaut desc)
     * - search: string (recherche dans name et slug)
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min((int) $request->query('per_page', 15), 100);
        $sort = $request->query('sort', 'created_at');
        $order = $request->query('order', 'desc') === 'asc' ? 'asc' : 'desc';
        $search = $request->query('search', '');

        $query = Offer::where('state', 'published');

        // Eager loading des produits publiés
        $query->with(['products' => function ($q) {
            $q->where('state', 'published');
        }]);

        // Filtrage par recherche
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // Tri sécurisé
        $sortableFields = ['name', 'created_at', 'updated_at', 'state'];
        if (in_array($sort, $sortableFields)) {
            $query->orderBy($sort, $order);
        } else {
            $query->orderBy('created_at', $order);
        }

        $offers = $query->paginate($perPage);

        return OfferWithProductsResource::collection($offers);
    }
}
