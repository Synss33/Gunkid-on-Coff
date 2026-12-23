<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CoffeeShopFacility extends Pivot
{
    protected $table = 'coffee_shop_facilities';

    protected $fillable = ['coffee_shop_id', 'facility_id', 'available', 'source_type', 'source_reference', 'observed_on', 'verification_status', 'verified_by', 'verified_at', 'notes'];

    protected function casts(): array
    {
        return ['available' => 'boolean', 'observed_on' => 'date', 'verified_at' => 'datetime'];
    }

    public function coffeeShop(): BelongsTo
    {
        return $this->belongsTo(CoffeeShop::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }
}
