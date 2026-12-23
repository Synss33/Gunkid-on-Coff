<?php

namespace App\Models;

use Database\Factories\CoffeeShopReviewFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoffeeShopReview extends Model
{
    /** @use HasFactory<CoffeeShopReviewFactory> */
    use HasFactory;

    protected $fillable = ['coffee_shop_id', 'name', 'email', 'rating', 'comment', 'suggestion', 'status', 'moderated_by', 'moderated_at'];

    protected $hidden = ['email'];

    protected function casts(): array
    {
        return ['rating' => 'integer', 'moderated_at' => 'datetime'];
    }

    public function coffeeShop(): BelongsTo
    {
        return $this->belongsTo(CoffeeShop::class);
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }
}
