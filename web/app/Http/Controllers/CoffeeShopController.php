<?php

namespace App\Http\Controllers;

use App\Models\CoffeeShop;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoffeeShopController extends Controller
{
    public function index(Request $request): View
    {
        $coffeeShops = CoffeeShop::query()
            ->with(['district', 'photos', 'ratingSnapshots' => fn ($query) => $query->where('is_current', true)->orderByRaw("CASE provider WHEN 'google_places' THEN 0 WHEN 'survey' THEN 1 ELSE 2 END")->latest('captured_at')->latest('id')])
            ->where('status', 'active')
            ->where('verification_status', 'verified')
            ->when($request->string('q')->trim()->isNotEmpty(), fn ($query) => $query->where('name', 'like', '%'.$request->string('q')->trim().'%'))
            ->when($request->integer('district_id') > 0, fn ($query) => $query->where('district_id', $request->integer('district_id')))
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('coffee-shops.index', ['coffeeShops' => $coffeeShops, 'districts' => District::query()->orderBy('name')->get()]);
    }

    public function show(CoffeeShop $coffeeShop): View
    {
        abort_unless($coffeeShop->status === 'active' && $coffeeShop->verification_status === 'verified', 404);

        return view('coffee-shops.show', [
            'coffeeShop' => $coffeeShop->load(['district', 'photos', 'menuItems' => fn ($query) => $query->where('verification_status', 'verified')->where('item_code', 'not like', 'PUBLIC-PRICE-REFERENCE')->orderBy('category')->orderBy('name'), 'facilities' => fn ($query) => $query->wherePivot('available', true)->wherePivot('verification_status', 'verified')->orderBy('name'), 'sources', 'ratingSnapshots' => fn ($query) => $query->where('is_current', true)->orderByRaw("CASE provider WHEN 'google_places' THEN 0 WHEN 'survey' THEN 1 ELSE 2 END")->latest('captured_at')->latest('id')]),
        ]);
    }
}
