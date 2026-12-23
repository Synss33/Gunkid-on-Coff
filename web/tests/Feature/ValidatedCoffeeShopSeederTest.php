<?php

namespace Tests\Feature;

use App\Models\CoffeeShop;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\MasterDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ValidatedCoffeeShopSeederTest extends TestCase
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

    public function test_validated_seed_is_repeatable_and_contains_only_survey_shops(): void
    {
        $this->seed(MasterDataSeeder::class);
        $this->seed(DatabaseSeeder::class);
        $firstShopIds = DB::table('coffee_shops')->orderBy('id')->pluck('id')->all();
        $this->seed(DatabaseSeeder::class);

        $this->assertSame($firstShopIds, DB::table('coffee_shops')->orderBy('id')->pluck('id')->all());
        $this->assertDatabaseCount('coffee_shops', 12);
        $this->assertDatabaseCount('coffee_shop_photos', 2);
        $this->assertDatabaseCount('menu_items', 12);
        $this->assertSame(12, DB::table('coffee_shop_rating_snapshots')->where('is_current', true)->count());
        $this->assertDatabaseMissing('coffee_shops', ['slug' => 'kedai-kopi-69-wonosari']);
        $this->assertSame(12, CoffeeShop::query()->published()->count());
        $this->assertSame(0, CoffeeShop::query()->published()->whereNotIn('slug', [
            'kopi-kenangan-wonosari', 'sender-coffee-patras-personal-space', 'nitik-coffee',
            'gogik-manu', 'warung-hl-kopilanbrongkos', 'nvcoffe-wonosari', 'semesta-coffee',
            'aroem-gendhis-coffee', 'sintas-coffee', 'roetin-coffee', 'mrikiniki-coffee', 'dings-coffee',
        ])->count());
        $this->assertDatabaseHas('menu_items', [
            'item_code' => 'VALIDATED-PRICE-REFERENCE',
            'price_rp' => 17000,
            'source_type' => 'direct_survey',
        ]);
    }
}
