<?php

namespace App\Models;

use Database\Factories\MenuItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    /** @use HasFactory<MenuItemFactory> */
    use HasFactory;

    protected $fillable = ['coffee_shop_id', 'item_code', 'name', 'category', 'price_rp', 'is_price_reference', 'source_type', 'source_reference', 'observed_on', 'verification_status', 'verified_by', 'verified_at', 'notes'];

    protected function casts(): array
    {
        return ['price_rp' => 'integer', 'is_price_reference' => 'boolean', 'observed_on' => 'date', 'verified_at' => 'datetime'];
    }

    public function coffeeShop(): BelongsTo
    {
        return $this->belongsTo(CoffeeShop::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
