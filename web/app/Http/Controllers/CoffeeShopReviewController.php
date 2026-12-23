<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\CoffeeShop;
use Illuminate\Http\RedirectResponse;

class CoffeeShopReviewController extends Controller
{
    public function store(StoreReviewRequest $request, CoffeeShop $coffeeShop): RedirectResponse
    {
        abort_unless($coffeeShop->isPublished(), 404);

        $coffeeShop->reviews()->create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'rating' => $request->validated('rating'),
            'comment' => $request->validated('comment'),
            'suggestion' => $request->validated('suggestion'),
            'status' => 'pending',
        ]);

        return to_route('coffee-shops.show', $coffeeShop)
            ->withFragment('ulasan')
            ->with('review_status', 'Terima kasih! Ulasan dan bintang Anda akan tampil setelah diperiksa admin.');
    }
}
