<?php

namespace App\Services\Decision;

use App\Models\CoffeeShop;

class Recommendation
{
    public function __construct(private readonly Roc $roc, private readonly Saw $saw, private readonly Haversine $haversine) {}

    /** @param array<int, string> $priority */
    /** @param array<string, mixed> $preferences */
    /** @return array{weights: array<string, float>, results: array<int, array<string, mixed>>, eligible_count: int} */
    public function recommend(float $latitude, float $longitude, float $radius, array $priority, array $preferences = []): array
    {
        $weights = $this->roc->weights($priority);
        $shops = CoffeeShop::query()
            ->with(['district', 'menuItems' => fn ($query) => $query->where('is_price_reference', true)->where('verification_status', 'verified'), 'facilities', 'currentObservation.alternativeScores.criterion', 'ratingSnapshots' => fn ($query) => $query->where('is_current', true)->orderByRaw("CASE provider WHEN 'google_places' THEN 0 WHEN 'survey' THEN 1 ELSE 2 END")->latest('captured_at')->latest('id')])
            ->where('status', 'active')
            ->where('verification_status', 'verified')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $alternatives = $shops->map(function (CoffeeShop $shop) use ($latitude, $longitude, $radius, $preferences): ?array {
            $distance = $this->haversine->distanceKm($latitude, $longitude, (float) $shop->latitude, (float) $shop->longitude);
            if ($distance > $radius) {
                return null;
            }

            $scoreData = $this->valuesFor($shop);
            if ($scoreData === null) {
                return null;
            }

            if (! $this->matchesBudget($scoreData['values']['C1'], $preferences['budget'] ?? 'any')) {
                return null;
            }

            if (! $this->matchesVisitPurpose($shop, $preferences['visit_purpose'] ?? null)) {
                return null;
            }

            if (! $this->matchesFacilities($shop, $preferences['facility_codes'] ?? [])) {
                return null;
            }

            return ['slug' => $shop->slug, 'shop' => $shop, 'distance_km' => $distance, ...$scoreData];
        })->filter()->values();

        $ranked = $this->saw->rank($alternatives->map(fn (array $alternative): array => ['slug' => $alternative['slug'], 'values' => $alternative['values']])->all(), $weights);
        $details = collect($ranked)->map(function (array $result) use ($alternatives, $preferences): array {
            $alternative = $alternatives->firstWhere('slug', $result['slug']);

            return [
                ...$result,
                'shop' => $alternative['shop'],
                'distance_km' => $alternative['distance_km'],
                'rating_provider' => $alternative['rating_provider'],
                'reasons' => $this->reasonsFor($alternative, $preferences),
            ];
        })->all();

        return ['weights' => $weights, 'results' => $details, 'eligible_count' => $alternatives->count()];
    }

    private function matchesBudget(float $price, string $budget): bool
    {
        return match ($budget) {
            'under_15000' => $price <= 15000,
            'under_25000' => $price <= 25000,
            'under_40000' => $price <= 40000,
            default => true,
        };
    }

    /** @param array<int, string> $facilityCodes */
    private function matchesFacilities(CoffeeShop $shop, array $facilityCodes): bool
    {
        if ($facilityCodes === []) {
            return true;
        }

        $availableFacilities = $this->verifiedFacilityCodes($shop);

        return array_diff($facilityCodes, $availableFacilities) === [];
    }

    private function matchesVisitPurpose(CoffeeShop $shop, ?string $purpose): bool
    {
        $availableFacilities = $this->verifiedFacilityCodes($shop);

        return match ($purpose) {
            'work' => array_intersect(['wifi', 'power_outlet'], $availableFacilities) !== [],
            'family' => array_intersect(['parking', 'toilet'], $availableFacilities) !== [],
            'outdoor' => in_array('outdoor', $availableFacilities, true),
            default => true,
        };
    }

    /** @return array<int, string> */
    private function verifiedFacilityCodes(CoffeeShop $shop): array
    {
        return $shop->facilities
            ->filter(fn ($facility): bool => $facility->pivot->available && $facility->pivot->verification_status === 'verified')
            ->pluck('code')
            ->all();
    }

    /** @param array<string, mixed> $alternative */
    /** @param array<string, mixed> $preferences */
    /** @return array<int, string> */
    private function reasonsFor(array $alternative, array $preferences): array
    {
        $reasons = ['Dalam radius pencarian'];
        $purposeLabels = [
            'work' => 'Mendukung kerja atau belajar',
            'relax' => 'Cocok untuk nongkrong santai',
            'family' => 'Nyaman untuk kunjungan bersama',
            'outdoor' => 'Memiliki pilihan area outdoor',
            'coffee' => 'Pilihan kopi tersedia',
        ];

        if (isset($purposeLabels[$preferences['visit_purpose'] ?? ''])) {
            $reasons[] = $purposeLabels[$preferences['visit_purpose']];
        }

        if (($preferences['budget'] ?? 'any') !== 'any') {
            $reasons[] = 'Sesuai batas budget';
        }

        if (($preferences['facility_codes'] ?? []) !== []) {
            $reasons[] = 'Memenuhi fasilitas pilihan';
        }

        return array_slice($reasons, 0, 3);
    }

    /** @return array<string, float>|null */
    private function valuesFor(CoffeeShop $shop): ?array
    {
        $price = $shop->menuItems->min('price_rp');
        $observation = $shop->currentObservation;
        $scores = $observation?->alternativeScores->keyBy(fn ($score) => $score->criterion->code);
        $ratingSnapshot = $shop->ratingSnapshots->first();
        $rating = $ratingSnapshot?->rating;
        $facilityCount = $shop->facilities->filter(fn ($facility) => $facility->pivot->available && $facility->pivot->verification_status === 'verified')->count();
        $facilityScore = match (true) {
            $facilityCount >= 7 => 5,
            $facilityCount >= 6 => 4,
            $facilityCount >= 4 => 3,
            $facilityCount >= 2 => 2,
            $facilityCount >= 0 => 1,
        };

        if ($price === null || $observation === null || $scores === null || $scores->count() < 2 || $rating === null) {
            return null;
        }

        foreach (['C3', 'C4'] as $criterion) {
            if (! $scores->has($criterion) || $scores[$criterion]->verification_status !== 'verified') {
                return null;
            }
        }

        return [
            'values' => ['C1' => (float) $price, 'C2' => (float) $facilityScore, 'C3' => (float) $scores['C3']->value, 'C4' => (float) $scores['C4']->value, 'C5' => (float) $rating],
            'rating_provider' => $ratingSnapshot->provider,
        ];
    }
}
