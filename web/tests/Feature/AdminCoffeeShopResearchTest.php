<?php

namespace Tests\Feature;

use App\Models\CoffeeShop;
use App\Models\Criterion;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminCoffeeShopResearchTest extends TestCase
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

    public function test_active_admin_can_save_research_snapshots_and_audit_history(): void
    {
        $admin = User::factory()->activeAdmin()->create();
        $shop = CoffeeShop::factory()->create();
        $facilities = Facility::factory()->count(2)->create();
        $criteria = [
            Criterion::factory()->create(['code' => 'C3']),
            Criterion::factory()->create(['code' => 'C4']),
        ];

        $payload = [
            'observed_on' => '2026-12-16',
            'source_reference' => 'Foto survei #001',
            'verification_status' => 'verified',
            'menu_name' => 'Kopi susu survei',
            'menu_price_rp' => 18000,
            'menu_source_reference' => 'Foto menu #001',
            'facility_ids' => [$facilities->first()->id],
            'c3_score' => 4,
            'c4_score' => 3.5,
            'observation_notes' => 'Ruang cukup tenang dan akses jalan terlihat baik.',
            'rating' => 4.6,
            'rating_count' => 24,
            'rating_source_url' => 'https://example.test/rating',
        ];

        $this->actingAs($admin)->get(route('admin.coffee-shops.research.edit', $shop))->assertOk()->assertSee('Periksa data kedai');
        $this->actingAs($admin)->put(route('admin.coffee-shops.research.update', $shop), $payload)
            ->assertRedirect(route('admin.coffee-shops.research.edit', $shop));

        $this->assertDatabaseHas('menu_items', ['coffee_shop_id' => $shop->id, 'price_rp' => 18000, 'verification_status' => 'verified']);
        $this->assertDatabaseHas('coffee_shop_facilities', ['coffee_shop_id' => $shop->id, 'facility_id' => $facilities->first()->id, 'available' => true, 'verification_status' => 'verified']);
        $this->assertDatabaseHas('observations', ['coffee_shop_id' => $shop->id, 'version' => 1, 'observation_status' => 'verified', 'is_current' => true]);
        $this->assertDatabaseHas('alternative_scores', ['criterion_id' => $criteria[0]->id, 'value' => 4]);
        $this->assertDatabaseHas('alternative_scores', ['criterion_id' => $criteria[1]->id, 'value' => 3.5]);
        $this->assertDatabaseHas('coffee_shop_rating_snapshots', ['coffee_shop_id' => $shop->id, 'provider' => 'survey', 'rating' => 4.6, 'is_current' => true]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'coffee_shop.research_updated', 'auditable_id' => $shop->id]);

        $payload['menu_price_rp'] = 20000;
        $payload['verification_status'] = 'pending';
        $this->actingAs($admin)->put(route('admin.coffee-shops.research.update', $shop), $payload)->assertRedirect();

        $this->assertDatabaseHas('menu_items', ['coffee_shop_id' => $shop->id, 'price_rp' => 20000, 'verification_status' => 'pending']);
        $this->assertDatabaseHas('observations', ['coffee_shop_id' => $shop->id, 'version' => 2, 'observation_status' => 'draft', 'is_current' => false]);
        $this->assertDatabaseHas('coffee_shop_rating_snapshots', ['coffee_shop_id' => $shop->id, 'provider' => 'survey', 'rating' => 4.6, 'is_current' => true]);
    }

    public function test_research_routes_require_active_admin(): void
    {
        $shop = CoffeeShop::factory()->create();

        $this->get(route('admin.coffee-shops.research.edit', $shop))->assertRedirect(route('admin.login'));
        $this->put(route('admin.coffee-shops.research.update', $shop), [])->assertRedirect(route('admin.login'));
    }
}
