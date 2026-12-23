<?php

namespace Tests\Feature;

use App\Models\AlternativeScore;
use App\Models\CoffeeShop;
use App\Models\CoffeeShopRatingSnapshot;
use App\Models\CoffeeShopSource;
use App\Models\CriteriaPriority;
use App\Models\Criterion;
use App\Models\Facility;
use App\Models\MenuItem;
use App\Models\Observation;
use Database\Seeders\MasterDataSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FoundationDatabaseTest extends TestCase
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

    public function test_application_data_is_repeatable_and_keeps_seeded_shops_unique(): void
    {
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('districts', 18);
        $this->assertDatabaseCount('criteria', 5);
        $this->assertDatabaseCount('facilities', 7);
        $this->assertDatabaseCount('reference_points', 1);
        $this->assertDatabaseHas('districts', ['code' => '340303', 'name' => 'Playen']);
        $this->assertDatabaseHas('criteria', ['code' => 'C1', 'type' => 'cost']);
        $this->assertSame(4, DB::table('criteria')->where('type', 'benefit')->count());
        $this->assertDatabaseHas('reference_points', ['verification_status' => 'pending', 'is_current' => false]);
        $this->assertDatabaseCount('coffee_shops', 12);
        $this->assertDatabaseCount('alternative_scores', 0);
        $this->assertDatabaseCount('menu_items', 12);
        $this->assertDatabaseHas('coffee_shops', ['slug' => 'roetin-coffee', 'name' => 'Roetin Coffee']);
        $this->assertDatabaseHas('coffee_shops', ['slug' => 'nvcoffe-wonosari', 'name' => 'NV.COFFEE']);
        $this->assertDatabaseHas('coffee_shops', ['slug' => 'kopi-kenangan-wonosari', 'name' => 'KOPI KENANGAN']);
        $this->assertDatabaseMissing('coffee_shops', ['slug' => 'kedai-kopi-69-wonosari']);
        $this->assertDatabaseCount('coffee_shop_photos', 2);
        $this->assertSame(12, DB::table('coffee_shop_rating_snapshots')->where('is_current', true)->count());
        $this->assertSame(12, CoffeeShop::query()->published()->count());
        $this->assertDatabaseCount('users', 0);
    }

    public function test_relations_preserve_unknown_facilities_and_observation_history(): void
    {
        $shop = CoffeeShop::factory()->create();
        $this->assertTrue($shop->district->is($shop->district()->first()));
        $this->assertCount(0, $shop->facilities);
        $menu = MenuItem::factory()->for($shop)->create();
        $this->assertTrue($menu->coffeeShop->is($shop));
        $this->assertSame('pending', $menu->verification_status);
        $this->assertSame('draft', $shop->status);
        $this->assertSame('pending', $shop->verification_status);
        $observation = $shop->observations()->create(['version' => 1, 'rubric_version' => 'v1', 'source_type' => 'direct_survey']);
        $shop->observations()->create(['version' => 2, 'rubric_version' => 'v1', 'source_type' => 'direct_survey']);
        $this->assertCount(2, $shop->fresh()->observations);
        $this->assertNull($observation->indicators);
        $this->assertNull($shop->currentObservation);
    }

    public function test_duplicate_place_ids_are_rejected(): void
    {
        CoffeeShop::factory()->create(['google_place_id' => 'unique-place']);
        $this->expectException(QueryException::class);
        CoffeeShop::factory()->create(['google_place_id' => 'unique-place']);
    }

    public function test_duplicate_menu_codes_within_a_shop_are_rejected(): void
    {
        $shop = CoffeeShop::factory()->create();
        MenuItem::factory()->for($shop)->create(['item_code' => 'REG-1']);
        $this->expectException(QueryException::class);
        MenuItem::factory()->for($shop)->create(['item_code' => 'REG-1']);
    }

    public function test_districts_referenced_by_shops_cannot_be_deleted(): void
    {
        $shop = CoffeeShop::factory()->create();
        $this->expectException(QueryException::class);
        $shop->district->delete();
    }

    public function test_orphaned_shop_relations_are_rejected(): void
    {
        $this->expectException(QueryException::class);
        CoffeeShop::factory()->create(['district_id' => 999999]);
    }

    public function test_only_one_current_observation_is_allowed_per_shop(): void
    {
        $shop = CoffeeShop::factory()->create();
        $shop->observations()->create(['version' => 1, 'rubric_version' => 'v1', 'source_type' => 'direct_survey', 'observation_status' => 'verified', 'is_current' => true]);
        $this->expectException(QueryException::class);
        $shop->observations()->create(['version' => 2, 'rubric_version' => 'v1', 'source_type' => 'direct_survey', 'observation_status' => 'verified', 'is_current' => true]);
    }

    public function test_nonpositive_menu_price_is_rejected_on_mariadb(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            $this->markTestSkipped('Domain CHECK constraints are verified against MariaDB.');
        }
        $this->expectException(QueryException::class);
        MenuItem::factory()->create(['price_rp' => 0]);
    }

    public function test_pending_reference_cannot_be_activated_on_mariadb(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            $this->markTestSkipped('Domain CHECK constraints are verified against MariaDB.');
        }
        $this->seed(MasterDataSeeder::class);
        $this->expectException(QueryException::class);
        DB::table('reference_points')->update(['is_current' => true]);
    }

    public function test_database_identity_command_succeeds(): void
    {
        $this->seed(MasterDataSeeder::class);
        $this->artisan('database:check')->expectsOutputToContain('Districts')->assertSuccessful();
    }

    public function test_facilities_distinguish_unknown_and_unavailable(): void
    {
        $shop = CoffeeShop::factory()->create();
        $facility = Facility::factory()->create();
        $this->assertCount(0, $shop->facilities);
        $shop->facilities()->attach($facility, ['available' => false, 'source_type' => 'direct_survey']);
        $this->assertFalse($shop->fresh()->facilities->first()->pivot->available);
        $this->assertSame('pending', $shop->fresh()->facilities->first()->pivot->verification_status);
    }

    public function test_duplicate_facilities_are_rejected(): void
    {
        $shop = CoffeeShop::factory()->create();
        $facility = Facility::factory()->create();
        $shop->facilities()->attach($facility, ['available' => true, 'source_type' => 'direct_survey']);
        $this->expectException(QueryException::class);
        $shop->facilities()->attach($facility, ['available' => false, 'source_type' => 'direct_survey']);
    }

    public function test_observation_scores_keep_their_evidence_and_criterion_relations(): void
    {
        $score = AlternativeScore::factory()->create();
        $this->assertSame('pending', $score->verification_status);
        $this->assertSame('3.0000', $score->value);
        $this->assertTrue($score->observation->alternativeScores->first()->is($score));
        $this->assertTrue($score->criterion->alternativeScores->first()->is($score));
        $this->expectException(QueryException::class);
        AlternativeScore::factory()->create(['observation_id' => $score->observation_id, 'criterion_id' => $score->criterion_id]);
    }

    public function test_research_observations_prevent_shop_deletion(): void
    {
        $observation = Observation::factory()->create();
        $this->expectException(QueryException::class);
        $observation->coffeeShop->delete();
    }

    public function test_sources_preserve_capture_date_and_origin(): void
    {
        $source = CoffeeShopSource::factory()->create(['source_type' => 'public_directory']);
        $this->assertSame('public_directory', $source->source_type);
        $this->assertNotNull($source->captured_at);
        $this->assertTrue($source->coffeeShop->sources->first()->is($source));
    }

    public function test_rating_history_allows_many_old_snapshots_and_one_current_snapshot(): void
    {
        $shop = CoffeeShop::factory()->create();
        CoffeeShopRatingSnapshot::factory()->count(2)->for($shop)->create();
        CoffeeShopRatingSnapshot::factory()->for($shop)->create(['is_current' => true]);
        $this->assertCount(3, $shop->ratingSnapshots);
        $this->expectException(QueryException::class);
        CoffeeShopRatingSnapshot::factory()->for($shop)->create(['is_current' => true]);
    }

    public function test_publishing_a_new_priority_version_preserves_history(): void
    {
        $this->seed(MasterDataSeeder::class);
        $criteria = Criterion::orderBy('code')->get();
        foreach ($criteria as $index => $criterion) {
            CriteriaPriority::create(['version' => 1, 'criterion_id' => $criterion->id, 'position' => $index + 1, 'is_default' => true, 'published_at' => now()]);
        }
        DB::transaction(function () use ($criteria): void {
            CriteriaPriority::where('is_default', true)->update(['is_default' => false]);
            foreach ($criteria->reverse()->values() as $index => $criterion) {
                CriteriaPriority::create(['version' => 2, 'criterion_id' => $criterion->id, 'position' => $index + 1, 'is_default' => true, 'published_at' => now()]);
            }
        });
        $this->assertDatabaseCount('criteria_priorities', 10);
        $this->assertSame(5, CriteriaPriority::where('version', 1)->count());
        $this->assertSame(5, CriteriaPriority::where('is_default', true)->where('version', 2)->count());
    }
}
