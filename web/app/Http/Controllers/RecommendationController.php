<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecommendationRequest;
use App\Services\Decision\Recommendation;
use Illuminate\View\View;

class RecommendationController extends Controller
{
    public function create(): View
    {
        return view('recommendations.create');
    }

    public function store(RecommendationRequest $request, Recommendation $recommendation): View
    {
        return view('recommendations.results', [
            'input' => $request->validated(),
            ...$recommendation->recommend(
                (float) $request->validated('latitude'),
                (float) $request->validated('longitude'),
                (float) $request->validated('radius'),
                $request->validated('priority'),
                $request->validated(),
            ),
        ]);
    }
}
