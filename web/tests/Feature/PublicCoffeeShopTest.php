<?php

namespace Tests\Feature;

use App\Models\CoffeeShop;
use App\Models\CoffeeShopRatingSnapshot;
use App\Models\District;
use App\Models\MenuItem;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PublicCoffeeShopTest extends TestCase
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

    public function test_public_jelajah_can_filter_and_show_a_shop(): void
    {
        $district = District::factory()->create(['name' => 'Patuk']);
        $shop = CoffeeShop::factory()->create(['district_id' => $district->id, 'name' => 'Kedai Jelajah', 'status' => 'active', 'verification_status' => 'verified']);

        $this->get(route('coffee-shops.index', ['q' => 'Kedai Jelajah']))
            ->assertOk()
            ->assertSee($shop->name)
            ->assertSee('Patuk');
        $this->get(route('coffee-shops.show', $shop))->assertOk()->assertSee($shop->name);
        $this->get(route('method'))->assertOk()->assertSee('Temukan kedai yang sesuai.');
    }

    public function test_validated_survey_shops_are_public_without_fabricated_location_or_review_counts(): void
    {
        $this->seed(DatabaseSeeder::class);
        $shop = CoffeeShop::query()->where('slug', 'kopi-kenangan-wonosari')->firstOrFail();

        $this->get(route('coffee-shops.index'))
            ->assertOk()
            ->assertSee('KOPI KENANGAN')
            ->assertSee('Peta lokasi belum tersedia karena koordinat kedai tervalidasi belum tercatat.')
            ->assertDontSee('0 ulasan');

        $this->get(route('coffee-shops.show', $shop))
            ->assertOk()
            ->assertSee('Americano')
            ->assertSee('Rp17.000')
            ->assertDontSee('0 ulasan')
            ->assertSee('Peta belum tersedia karena koordinat lokasi belum tercatat.');
    }

    public function test_archived_shop_is_not_public(): void
    {
        $shop = CoffeeShop::factory()->create(['status' => 'archived']);

        $this->get(route('coffee-shops.show', $shop))->assertNotFound();
    }

    public function test_draft_and_unverified_shops_are_not_public(): void
    {
        $draft = CoffeeShop::factory()->create(['status' => 'draft', 'verification_status' => 'verified']);
        $unverified = CoffeeShop::factory()->create(['status' => 'active', 'verification_status' => 'pending']);
        $rejected = CoffeeShop::factory()->create(['status' => 'active', 'verification_status' => 'rejected']);

        $this->get(route('coffee-shops.index'))
            ->assertOk()
            ->assertDontSee($draft->name)
            ->assertDontSee($unverified->name)
            ->assertDontSee($rejected->name);
        $this->get(route('coffee-shops.show', $draft))->assertNotFound();
        $this->get(route('coffee-shops.show', $unverified))->assertNotFound();
        $this->get(route('coffee-shops.show', $rejected))->assertNotFound();
    }

    public function test_published_scope_only_returns_active_and_verified_shops(): void
    {
        $published = CoffeeShop::factory()->create(['status' => 'active', 'verification_status' => 'verified']);
        CoffeeShop::factory()->create(['status' => 'active', 'verification_status' => 'pending']);
        CoffeeShop::factory()->create(['status' => 'active', 'verification_status' => 'rejected']);
        CoffeeShop::factory()->create(['status' => 'draft', 'verification_status' => 'verified']);
        CoffeeShop::factory()->create(['status' => 'archived', 'verification_status' => 'verified']);

        $this->assertSame([$published->id], CoffeeShop::query()->published()->pluck('id')->all());
    }

    public function test_public_shop_displays_current_rating_and_review_count(): void
    {
        $shop = CoffeeShop::factory()->create(['status' => 'active', 'verification_status' => 'verified']);
        CoffeeShopRatingSnapshot::factory()->for($shop)->create([
            'provider' => 'google_places',
            'rating' => 4.7,
            'rating_count' => 128,
            'is_current' => true,
            'source_url' => 'https://maps.google.com/?cid=789',
        ]);

        $this->get(route('coffee-shops.index'))->assertOk()->assertSee('4,7/5')->assertSee('128 ulasan');
        $this->get(route('coffee-shops.show', $shop))->assertOk()->assertSee('4,7/5')->assertSee('128 ulasan')->assertSee('Sumber rating');
    }

    public function test_public_shop_displays_recommended_menu_cards(): void
    {
        $shop = CoffeeShop::factory()->create(['status' => 'active', 'verification_status' => 'verified']);
        MenuItem::factory()->for($shop)->create([
            'item_code' => 'RECOMMENDED-01',
            'name' => 'Kopi pilihan kedai',
            'verification_status' => 'verified',
        ]);

        $this->get(route('coffee-shops.show', $shop))
            ->assertOk()
            ->assertSee('Menu rekomendasi')
            ->assertSee('Kopi pilihan kedai')
            ->assertSee('Rp15.000')
            ->assertDontSee('Informasi publik');
    }
}
