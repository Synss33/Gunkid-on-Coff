<?php

namespace App\Models;

use Database\Factories\CoffeeShopFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class CoffeeShop extends Model
{
    /** @use HasFactory<CoffeeShopFactory> */
    use HasFactory;

    protected $fillable = ['district_id', 'slug', 'name', 'address', 'latitude', 'longitude', 'description', 'opening_hours', 'seat_count', 'seat_types', 'phone', 'website_url', 'google_place_id', 'google_maps_url', 'google_price_level', 'google_synced_at', 'verification_status', 'verified_by', 'verified_on', 'status', 'is_demo'];

    protected function casts(): array
    {
        return ['latitude' => 'decimal:7', 'longitude' => 'decimal:7', 'google_synced_at' => 'datetime', 'verified_on' => 'date', 'seat_count' => 'integer', 'is_demo' => 'boolean'];
    }

    /**
     * @param  Builder<CoffeeShop>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'active')->where('verification_status', 'verified');
    }

    public function isPublished(): bool
    {
        return $this->status === 'active' && $this->verification_status === 'verified';
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(CoffeeShopPhoto::class)->orderBy('sort_order');
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'coffee_shop_facilities')
            ->using(CoffeeShopFacility::class)
            ->withPivot(['available', 'source_type', 'source_reference', 'observed_on', 'verification_status', 'verified_by', 'verified_at', 'notes'])
            ->withTimestamps();
    }

    public function sources(): HasMany
    {
        return $this->hasMany(CoffeeShopSource::class);
    }

    public function syncs(): HasMany
    {
        return $this->hasMany(CoffeeShopSync::class);
    }

    public function ratingSnapshots(): HasMany
    {
        return $this->hasMany(CoffeeShopRatingSnapshot::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(CoffeeShopReview::class);
    }

    public function observations(): HasMany
    {
        return $this->hasMany(Observation::class);
    }

    public function currentObservation(): HasOne
    {
        return $this->hasOne(Observation::class)->where('is_current', true)->where('observation_status', 'verified');
    }

    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AuditLog::class, 'auditable');
    }
}
