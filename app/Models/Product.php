<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'offer_id',
        'name',
        'sku',
        'image',
        'price',
        'state',
    ];

    /**
     * @return BelongsTo<Offer, self>
     * 
     */
    public function offer(): BelongsTo 
    {
        return $this->belongsTo(Offer::class);
    }
}