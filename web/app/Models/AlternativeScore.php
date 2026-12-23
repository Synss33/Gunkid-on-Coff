<?php

namespace App\Models;

use Database\Factories\AlternativeScoreFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlternativeScore extends Model
{
    /** @use HasFactory<AlternativeScoreFactory> */
    use HasFactory;

    protected $fillable = ['observation_id', 'criterion_id', 'value', 'evidence', 'source_type', 'verification_status', 'verified_at', 'verified_by'];

    protected function casts(): array
    {
        return ['value' => 'decimal:4', 'verified_at' => 'datetime'];
    }

    public function observation(): BelongsTo
    {
        return $this->belongsTo(Observation::class);
    }

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
