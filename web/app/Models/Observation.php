<?php

namespace App\Models;

use Database\Factories\ObservationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Observation extends Model
{
    /** @use HasFactory<ObservationFactory> */
    use HasFactory;

    protected $fillable = ['coffee_shop_id', 'version', 'rubric_version', 'observed_on', 'source_type', 'source_reference', 'indicators', 'reference_point_id', 'reference_name', 'reference_latitude', 'reference_longitude', 'rating', 'rating_source', 'rating_recorded_on', 'notes', 'observation_status', 'is_current', 'verified_by', 'verified_at'];

    protected function casts(): array
    {
        return ['version' => 'integer', 'observed_on' => 'date', 'indicators' => 'array', 'reference_latitude' => 'decimal:7', 'reference_longitude' => 'decimal:7', 'rating' => 'decimal:4', 'rating_recorded_on' => 'date', 'is_current' => 'boolean', 'verified_at' => 'datetime'];
    }

    public function coffeeShop(): BelongsTo
    {
        return $this->belongsTo(CoffeeShop::class);
    }

    public function referencePoint(): BelongsTo
    {
        return $this->belongsTo(ReferencePoint::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function alternativeScores(): HasMany
    {
        return $this->hasMany(AlternativeScore::class);
    }
}
