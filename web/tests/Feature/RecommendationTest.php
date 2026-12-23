<?php

namespace Tests\Feature;

use App\Models\CoffeeShop;
use App\Models\CoffeeShopRatingSnapshot;
use App\Models\Criterion;
use App\Models\District;
use App\Models\MenuItem;
use App\Models\Observation;
use Database\Seeders\CoffeeShopSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class RecommendationTest extends TestCase
{
    use RefreshDatabase {
        refreshDatabase as private refreshIsolatedDatabase;
    }

    public function refreshDatabase(): void
    {
        $database = DB::connection()->getDatabaseName();
        if ($database !== ':memory:' && $database !== 'gunkid_on_coff_v2_test') {
            throw new \RuntimeException('Refusing to refresh a database other than the dedicated test schema.');
        }

        $this->refreshIsolatedDatabase();
    }

    public function test_recommendation_form_is_public_and_empty_state_is_explained(): void
    {
        $this->get(route('recommendations.create'))->assertOk()->assertSee('Cari tempat ngopi yang paling sesuai.');
        $this->post(route('recommendations.store'), [
            'latitude' => -7.967,
            'longitude' => 110.6,
            'radius' => 5,
        ])->assertOk()->assertSee('Belum ada kedai yang sesuai.');
    }

    public function test_recommendation_uses_only_complete_verified_candidates(): void
    {
        $this->seed();
        $district = District::query()->firstOrFail();
        $criteria = Criterion::query()->get()->keyBy('code');
        $shop = CoffeeShop::factory()->create([
            'district_id' => $district->id,
            'status' => 'active',
            'verification_status' => 'verified',
            'latitude' => -7.967,
            'longitude' => 110.6,
        ]);
        MenuItem::factory()->for($shop)->create(['verification_status' => 'verified', 'is_price_reference' => true]);
        CoffeeShopRatingSnapshot::factory()->for($shop)->create(['is_current' => true]);
        CoffeeShopRatingSnapshot::factory()->for($shop)->create(['provider' => 'survey', 'rating' => 5, 'is_current' => true]);
        $observation = Observation::factory()->for($shop)->create(['observation_status' => 'verified', 'is_current' => true]);
        foreach (['C3' => 4, 'C4' => 5] as $code => $value) {
            $observation->alternativeScores()->create(['criterion_id' => $criteria[$code]->id, 'value' => $value, 'source_type' => 'direct_survey', 'verification_status' => 'verified']);
        }

        $this->post(route('recommendations.store'), [
            'latitude' => -7.967,
            'longitude' => 110.6,
            'radius' => 5,
            'priority' => ['C1', 'C2', 'C3', 'C4', 'C5'],
        ])->assertOk()->assertSee($shop->name)->assertSee('Rekomendasi 1')->assertSee('Kenapa tempat ini cocok')->assertSee('Rating berdasarkan data publik yang tersedia.');
    }

    public function test_recommendation_rejects_duplicate_priorities(): void
    {
        $this->from(route('recommendations.create'))->post(route('recommendations.store'), [
            'latitude' => -7.967,
            'longitude' => 110.6,
            'radius' => 5,
            'priority' => ['C1', 'C1', 'C3', 'C4', 'C5'],
        ])->assertRedirect(route('recommendations.create'))->assertSessionHasErrors('priority');
    }

    public function test_seeded_coffee_shops_produce_recommendation_candidates(): void
    {
        $this->seed();
        $this->seed(CoffeeShopSeeder::class);

        $this->post(route('recommendations.store'), [
            'latitude' => -7.967,
            'longitude' => 110.6,
            'radius' => 20,
            'priority' => ['C1', 'C2', 'C3', 'C4', 'C5'],
        ])->assertOk()
            ->assertSee('Roetin Coffee')
            ->assertSee('KEDAI KOPI 69 WONOSARI')
            ->assertDontSee('Data demo')
            ->assertDontSee('presentasi');
    }

    public function test_recommendation_requests_are_rate_limited_per_ip(): void
    {
        RateLimiter::clear('127.0.0.1');

        $payload = [
            'latitude' => -7.967,
            'longitude' => 110.6,
            'radius' => 5,
            'priority' => ['C1', 'C2', 'C3', 'C4', 'C5'],
        ];

        for ($attempt = 1; $attempt <= 30; $attempt++) {
            $this->post(route('recommendations.store'), $payload)->assertOk();
        }

        $this->post(route('recommendations.store'), $payload)->assertTooManyRequests();
    }
}
