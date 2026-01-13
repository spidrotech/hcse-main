<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $image
 * @property string|null $description
 * @property string $state
 * @property Collection<int, Product> $products
 *
 * @method static Builder<self> ofState(string $state)
 */
class Offer extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'description',
        'state',
    ];

    /**
     * @param Builder<self> $query
     * @param string $state
     * @return Builder<self>
     */
    public function scopeOfState(Builder $query, string $state): Builder
    {
        return $query->where('state', $state);
    }

    /**
     * @return HasMany<Product, self>
     * 
     */
    public function products(): HasMany 
    {
        return $this->hasMany(Product::class);
    }
}