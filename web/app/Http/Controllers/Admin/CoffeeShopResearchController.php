<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CoffeeShopResearchRequest;
use App\Models\CoffeeShop;
use App\Models\CoffeeShopRatingSnapshot;
use App\Models\Facility;
use App\Models\Observation;
use App\Models\ReferencePoint;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CoffeeShopResearchController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function edit(CoffeeShop $coffeeShop): View
    {
        return view('admin.coffee-shops.research', [
            'coffeeShop' => $coffeeShop->load(['district', 'menuItems' => fn ($query) => $query->latest('observed_on')->latest('id'), 'facilities', 'observations.alternativeScores.criterion', 'ratingSnapshots' => fn ($query) => $query->latest('captured_at')->latest('id')]),
            'facilities' => Facility::query()->orderBy('name')->get(),
            'referencePoint' => ReferencePoint::query()->where('is_current', true)->where('verification_status', 'verified')->first(),
        ]);
    }

    public function update(CoffeeShopResearchRequest $request, CoffeeShop $coffeeShop): RedirectResponse
    {
        $data = $request->validated();
        $status = $data['verification_status'];

        $changes = DB::transaction(function () use ($coffeeShop, $data, $status): array {
            $this->saveMenu($coffeeShop, $data, $status);
            $this->saveFacilities($coffeeShop, $data, $status);
            $observation = $this->saveObservation($coffeeShop, $data, $status);
            $rating = $this->saveRating($coffeeShop, $data, $status);

            return ['observation_id' => $observation?->id, 'rating_id' => $rating?->id, 'verification_status' => $status];
        });

        $this->auditLogger->record('coffee_shop.research_updated', $coffeeShop, newValues: $changes);

        return to_route('admin.coffee-shops.research.edit', $coffeeShop)->with('status', 'Pemeriksaan data kedai berhasil disimpan sebagai versi baru.');
    }

    /** @param array<string, mixed> $data */
    private function saveMenu(CoffeeShop $coffeeShop, array $data, string $status): void
    {
        if (blank($data['menu_name'] ?? null) || blank($data['menu_price_rp'] ?? null)) {
            return;
        }

        $coffeeShop->menuItems()->create([
            'item_code' => 'SURVEY-'.Str::uuid(),
            'name' => $data['menu_name'],
            'category' => 'coffee',
            'price_rp' => $data['menu_price_rp'],
            'is_price_reference' => true,
            'source_type' => 'direct_survey',
            'source_reference' => $data['menu_source_reference'] ?? null,
            'observed_on' => $data['observed_on'] ?? now()->toDateString(),
            'verification_status' => $status,
            'verified_by' => $status === 'verified' ? auth()->id() : null,
            'verified_at' => $status === 'verified' ? now() : null,
        ]);
    }

    /** @param array<string, mixed> $data */
    private function saveFacilities(CoffeeShop $coffeeShop, array $data, string $status): void
    {
        $selected = collect($data['facility_ids'] ?? [])->map(fn (mixed $id): int => (int) $id)->all();
        foreach (Facility::query()->get() as $facility) {
            $coffeeShop->facilities()->syncWithoutDetaching([
                $facility->id => [
                    'available' => in_array($facility->id, $selected, true),
                    'source_type' => 'direct_survey',
                    'source_reference' => $data['source_reference'] ?? null,
                    'observed_on' => $data['observed_on'] ?? now()->toDateString(),
                    'verification_status' => $status,
                    'verified_by' => $status === 'verified' ? auth()->id() : null,
                    'verified_at' => $status === 'verified' ? now() : null,
                    'notes' => 'Hasil survei langsung.',
                ],
            ]);
        }
    }

    /** @param array<string, mixed> $data */
    private function saveObservation(CoffeeShop $coffeeShop, array $data, string $status): ?Observation
    {
        if (blank($data['c3_score'] ?? null) && blank($data['c4_score'] ?? null) && blank($data['observation_notes'] ?? null)) {
            return null;
        }

        $version = ((int) $coffeeShop->observations()->max('version')) + 1;
        $observationStatus = $status === 'pending' ? 'draft' : $status;

        if ($observationStatus === 'verified') {
            $coffeeShop->observations()->where('is_current', true)->update(['is_current' => false]);
        }

        $observation = $coffeeShop->observations()->create([
            'version' => $version,
            'rubric_version' => 'v1',
            'observed_on' => $data['observed_on'] ?? now()->toDateString(),
            'source_type' => 'direct_survey',
            'source_reference' => $data['source_reference'] ?? null,
            'notes' => $data['observation_notes'] ?? null,
            'observation_status' => $observationStatus,
            'is_current' => $observationStatus === 'verified',
            'verified_by' => $status === 'verified' ? auth()->id() : null,
            'verified_at' => $status === 'verified' ? now() : null,
        ]);

        foreach (['C3' => $data['c3_score'] ?? null, 'C4' => $data['c4_score'] ?? null] as $code => $value) {
            if ($value !== null) {
                $criterion = DB::table('criteria')->where('code', $code)->first();
                $observation->alternativeScores()->create([
                    'criterion_id' => $criterion->id,
                    'value' => $value,
                    'evidence' => $data['observation_notes'] ?? null,
                    'source_type' => 'direct_survey',
                    'verification_status' => $status,
                    'verified_by' => $status === 'verified' ? auth()->id() : null,
                    'verified_at' => $status === 'verified' ? now() : null,
                ]);
            }
        }

        return $observation;
    }

    /** @param array<string, mixed> $data */
    private function saveRating(CoffeeShop $coffeeShop, array $data, string $status): ?CoffeeShopRatingSnapshot
    {
        if (blank($data['rating'] ?? null)) {
            return null;
        }

        if ($status === 'verified') {
            $coffeeShop->ratingSnapshots()->where('provider', 'survey')->where('is_current', true)->update(['is_current' => false]);
        }

        return $coffeeShop->ratingSnapshots()->create([
            'provider' => 'survey',
            'rating' => $data['rating'],
            'rating_count' => $data['rating_count'] ?? null,
            'source_url' => $data['rating_source_url'] ?? null,
            'captured_at' => now(),
            'is_current' => $status === 'verified',
        ]);
    }
}
