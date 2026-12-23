<?php

namespace App\Models;

use Database\Factories\CoffeeShopPhotoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoffeeShopPhoto extends Model
{
    /** @use HasFactory<CoffeeShopPhotoFactory> */
    use HasFactory;

    protected $fillable = ['coffee_shop_id', 'path', 'alt_text', 'credit', 'sort_order'];

    public function coffeeShop(): BelongsTo
    {
        return $this->belongsTo(CoffeeShop::class);
    }
}
