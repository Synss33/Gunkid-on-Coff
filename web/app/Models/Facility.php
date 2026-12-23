<?php

namespace App\Models;

use Database\Factories\FacilityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Facility extends Model
{
    /** @use HasFactory<FacilityFactory> */
    use HasFactory;

    protected $fillable = ['code', 'name'];

    public function coffeeShops(): BelongsToMany
    {
        return $this->belongsToMany(CoffeeShop::class, 'coffee_shop_facilities')
            ->using(CoffeeShopFacility::class)
            ->withPivot(['available', 'source_type', 'source_reference', 'observed_on', 'verification_status', 'verified_by', 'verified_at', 'notes'])
            ->withTimestamps();
    }
}
