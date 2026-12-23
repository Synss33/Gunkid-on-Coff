<?php

namespace App\Models;

use Database\Factories\CriterionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criterion extends Model
{
    /** @use HasFactory<CriterionFactory> */
    use HasFactory;

    protected $fillable = ['code', 'name', 'type', 'unit', 'description'];

    public function alternativeScores(): HasMany
    {
        return $this->hasMany(AlternativeScore::class);
    }

    public function priorities(): HasMany
    {
        return $this->hasMany(CriteriaPriority::class);
    }
}
