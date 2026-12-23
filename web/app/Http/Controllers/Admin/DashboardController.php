<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoffeeShop;
use App\Models\ReferencePoint;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalShops' => CoffeeShop::count(),
            'activeShops' => CoffeeShop::where('status', 'active')->count(),
            'pendingShops' => CoffeeShop::where('verification_status', 'pending')->count(),
            'verifiedShops' => CoffeeShop::where('verification_status', 'verified')->count(),
            'referencePoint' => ReferencePoint::where('is_current', true)->where('verification_status', 'verified')->first(),
        ]);
    }
}
