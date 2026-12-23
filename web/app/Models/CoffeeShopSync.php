<?php

namespace App\Models;

use Database\Factories\CoffeeShopSyncFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoffeeShopSync extends Model
{
    /** @use HasFactory<CoffeeShopSyncFactory> */
    use HasFactory;

    protected $fillable = ['coffee_shop_id', 'source', 'query', 'started_at', 'finished_at', 'created_count', 'updated_count', 'skipped_count', 'failed_count', 'error_summary'];

    protected function casts(): array
    {
        return ['started_at' => 'datetime', 'finished_at' => 'datetime', 'created_count' => 'integer', 'updated_count' => 'integer', 'skipped_count' => 'integer', 'failed_count' => 'integer'];
    }

    public function coffeeShop(): BelongsTo
    {
        return $this->belongsTo(CoffeeShop::class);
    }
}
