<?php

namespace App\Models;

use Database\Factories\ReferencePointFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReferencePoint extends Model
{
    /** @use HasFactory<ReferencePointFactory> */
    use HasFactory;

    protected $fillable = ['code', 'name', 'latitude', 'longitude', 'purpose', 'verification_status', 'source_reference', 'is_current', 'created_by'];

    protected function casts(): array
    {
        return ['latitude' => 'decimal:7', 'longitude' => 'decimal:7', 'is_current' => 'boolean'];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function observations(): HasMany
    {
        return $this->hasMany(Observation::class);
    }
}
