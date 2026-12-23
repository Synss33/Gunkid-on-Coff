<?php

namespace App\Models;

use Database\Factories\CoffeeShopRatingSnapshotFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoffeeShopRatingSnapshot extends Model
{
    /** @use HasFactory<CoffeeShopRatingSnapshotFactory> */
    use HasFactory;

    protected $fillable = ['coffee_shop_id', 'provider', 'rating', 'rating_count', 'source_url', 'captured_at', 'is_current'];

    protected function casts(): array
    {
        return ['rating' => 'decimal:4', 'rating_count' => 'integer', 'captured_at' => 'datetime', 'is_current' => 'boolean'];
    }

    public function coffeeShop(): BelongsTo
    {
        return $this->belongsTo(CoffeeShop::class);
    }
}
