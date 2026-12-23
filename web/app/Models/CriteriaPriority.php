<?php

namespace App\Models;

use Database\Factories\CriteriaPriorityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CriteriaPriority extends Model
{
    /** @use HasFactory<CriteriaPriorityFactory> */
    use HasFactory;

    protected $table = 'criteria_priorities';

    protected $fillable = ['version', 'criterion_id', 'position', 'is_default', 'published_at', 'published_by'];

    protected function casts(): array
    {
        return ['version' => 'integer', 'position' => 'integer', 'is_default' => 'boolean', 'published_at' => 'datetime'];
    }

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }
}
