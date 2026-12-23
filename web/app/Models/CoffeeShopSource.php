<?php

namespace App\Models;

use Database\Factories\CoffeeShopSourceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoffeeShopSource extends Model
{
    /** @use HasFactory<CoffeeShopSourceFactory> */
    use HasFactory;

    protected $fillable = ['coffee_shop_id', 'source_type', 'source_url', 'source_reference', 'captured_at', 'notes'];

    protected function casts(): array
    {
        return ['captured_at' => 'datetime'];
    }

    public function coffeeShop(): BelongsTo
    {
        return $this->belongsTo(CoffeeShop::class);
    }
}
