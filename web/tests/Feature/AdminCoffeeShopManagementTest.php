<?php

namespace Tests\Feature;

use App\Models\CoffeeShop;
use App\Models\District;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminCoffeeShopManagementTest extends TestCase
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

    public function test_active_admin_can_create_a_coffee_shop_and_audit_it(): void
    {
        $admin = User::factory()->activeAdmin()->create();
        $district = District::factory()->create();

        $this->actingAs($admin)->post(route('admin.coffee-shops.store'), [
            'district_id' => $district->id,
            'name' => 'Kedai Bukit',
            'address' => 'Patuk, Gunungkidul',
            'latitude' => '-7.9000000',
            'longitude' => '110.5000000',
            'status' => 'draft',
            'verification_status' => 'pending',
        ])->assertRedirect(route('admin.coffee-shops.index'));

        $shop = CoffeeShop::query()->firstOrFail();
        $this->assertSame('kedai-bukit', $shop->slug);
        $this->assertFalse($shop->is_demo);
        $this->assertDatabaseHas('coffee_shop_sources', ['coffee_shop_id' => $shop->id, 'source_type' => 'admin_input']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'coffee_shop.created', 'auditable_id' => $shop->id]);
    }

    public function test_admin_crud_does_not_accept_legacy_external_provider_fields(): void
    {
        $admin = User::factory()->activeAdmin()->create();
        $district = District::factory()->create();

        $this->actingAs($admin)->post(route('admin.coffee-shops.store'), [
            'district_id' => $district->id,
            'name' => 'Kedai Lokal',
            'status' => 'draft',
            'verification_status' => 'pending',
            'google_place_id' => 'legacy-place-id',
            'google_maps_url' => 'https://maps.google.com/?cid=123',
            'google_price_level' => 'PRICE_LEVEL_MODERATE',
        ])->assertRedirect(route('admin.coffee-shops.index'));

        $shop = CoffeeShop::query()->firstOrFail();

        $this->assertNull($shop->google_place_id);
        $this->assertNull($shop->google_maps_url);
        $this->assertNull($shop->google_price_level);
    }

    public function test_admin_can_update_and_archive_a_coffee_shop(): void
    {
        $admin = User::factory()->activeAdmin()->create();
        $shop = CoffeeShop::factory()->create();

        $this->actingAs($admin)->put(route('admin.coffee-shops.update', $shop), [
            'district_id' => $shop->district_id,
            'name' => 'Nama Baru',
            'status' => 'active',
            'verification_status' => 'verified',
        ])->assertRedirect(route('admin.coffee-shops.index'));

        $shop->refresh();
        $this->assertSame('Nama Baru', $shop->name);
        $this->assertSame($admin->id, $shop->verified_by);
        $this->assertNotNull($shop->verified_on);

        $this->actingAs($admin)->delete(route('admin.coffee-shops.destroy', $shop))
            ->assertRedirect(route('admin.coffee-shops.index'));
        $this->assertDatabaseHas('coffee_shops', ['id' => $shop->id, 'status' => 'archived']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'coffee_shop.archived', 'auditable_id' => $shop->id]);
    }

    public function test_archiving_preserves_the_coffee_shop_record(): void
    {
        $admin = User::factory()->activeAdmin()->create();
        $shop = CoffeeShop::factory()->create(['status' => 'active']);

        $this->actingAs($admin)->delete(route('admin.coffee-shops.destroy', $shop))->assertRedirect();

        $this->assertDatabaseHas('coffee_shops', ['id' => $shop->id, 'status' => 'archived']);
        $this->assertNotNull(CoffeeShop::query()->find($shop->id));
    }
}
