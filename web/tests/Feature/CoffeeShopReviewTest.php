<?php

namespace Tests\Feature;

use App\Models\CoffeeShop;
use App\Models\CoffeeShopReview;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class CoffeeShopReviewTest extends TestCase
{
    use RefreshDatabase {
        refreshDatabase as private refreshIsolatedDatabase;
    }

    public function refreshDatabase(): void
    {
        $database = DB::connection()->getDatabaseName();
        if ($database !== ':memory:' && $database !== 'gunkid_on_coff_v2_test') {
            throw new \RuntimeException('Refreshing a database other than the dedicated test schema is not allowed.');
        }

        $this->refreshIsolatedDatabase();
    }

    public function test_guest_can_submit_a_star_review_and_it_waits_for_admin_approval(): void
    {
        $shop = $this->publishedShop();

        $response = $this->post(route('coffee-shops.reviews.store', $shop), $this->validPayload());

        $response->assertRedirect(route('coffee-shops.show', $shop).'#ulasan');
        $response->assertSessionHas('review_status');

        $this->assertDatabaseHas('coffee_shop_reviews', [
            'coffee_shop_id' => $shop->id,
            'name' => 'Nadia Pengunjung',
            'email' => 'nadia.rahasia@example.com',
            'rating' => 4,
            'comment' => 'Kopinya enak sekali dan baristanya ramah.',
            'suggestion' => 'Tambah colokan listrik di area indoor.',
            'status' => 'pending',
            'moderated_by' => null,
            'moderated_at' => null,
        ]);

        $this->get(route('coffee-shops.show', $shop))
            ->assertOk()
            ->assertDontSee('Kopinya enak sekali dan baristanya ramah.')
            ->assertDontSee('Nadia Pengunjung')
            ->assertDontSee('nadia.rahasia@example.com');
    }

    public function test_approved_reviews_and_star_summary_are_visible_without_email(): void
    {
        $shop = $this->publishedShop();

        CoffeeShopReview::factory()->for($shop)->approved()->create([
            'name' => 'Andi Pengunjung',
            'email' => 'andi.rahasia@example.com',
            'rating' => 5,
            'comment' => 'Suasana nyaman untuk bekerja.',
            'suggestion' => 'Tambah colokan listrik.',
        ]);
        CoffeeShopReview::factory()->for($shop)->approved()->create([
            'name' => 'Budi Pengunjung',
            'email' => 'budi.rahasia@example.com',
            'rating' => 4,
            'comment' => 'Kopi susunya pas.',
            'suggestion' => null,
        ]);
        CoffeeShopReview::factory()->for($shop)->create([
            'name' => 'Pending Pengunjung',
            'rating' => 1,
            'comment' => 'Ulasan yang belum disetujui.',
        ]);
        CoffeeShopReview::factory()->for($shop)->rejected()->create([
            'name' => 'Rejected Pengunjung',
            'rating' => 2,
            'comment' => 'Ulasan yang ditolak admin.',
        ]);

        $this->get(route('coffee-shops.show', $shop))
            ->assertOk()
            ->assertSee('Rata-rata bintang pengunjung')
            ->assertSee('4,5/5')
            ->assertSee('2 ulasan ditampilkan')
            ->assertSee('Andi Pengunjung')
            ->assertSee('Suasana nyaman untuk bekerja.')
            ->assertSee('Tambah colokan listrik.')
            ->assertSee('Budi Pengunjung')
            ->assertSee('Kopi susunya pas.')
            ->assertSee('5 dari 5 bintang')
            ->assertSee('4 dari 5 bintang')
            ->assertDontSee('andi.rahasia@example.com')
            ->assertDontSee('budi.rahasia@example.com')
            ->assertDontSee('Pending Pengunjung')
            ->assertDontSee('Ulasan yang belum disetujui.')
            ->assertDontSee('Rejected Pengunjung')
            ->assertDontSee('Ulasan yang ditolak admin.');
    }

    public function test_review_requires_valid_name_email_star_and_comment_while_suggestion_is_optional(): void
    {
        $shop = $this->publishedShop();

        $this->post(route('coffee-shops.reviews.store', $shop), [])
            ->assertSessionHasErrors(['name', 'email', 'rating', 'comment']);
        $this->post(route('coffee-shops.reviews.store', $shop), $this->validPayload(['email' => 'bukan-email', 'rating' => 6]))
            ->assertSessionHasErrors(['email', 'rating']);

        $this->assertDatabaseCount('coffee_shop_reviews', 0);

        $this->post(route('coffee-shops.reviews.store', $shop), $this->validPayload(['rating' => 1, 'suggestion' => null]))
            ->assertRedirect(route('coffee-shops.show', $shop).'#ulasan');

        $this->assertDatabaseHas('coffee_shop_reviews', [
            'coffee_shop_id' => $shop->id,
            'rating' => 1,
            'suggestion' => null,
            'status' => 'pending',
        ]);
    }

    public function test_reviews_cannot_be_submitted_for_shops_that_are_not_published(): void
    {
        $shops = [
            CoffeeShop::factory()->create(['status' => 'active', 'verification_status' => 'pending']),
            CoffeeShop::factory()->create(['status' => 'active', 'verification_status' => 'rejected']),
            CoffeeShop::factory()->create(['status' => 'draft', 'verification_status' => 'verified']),
            CoffeeShop::factory()->create(['status' => 'archived', 'verification_status' => 'verified']),
        ];

        foreach ($shops as $shop) {
            $this->post(route('coffee-shops.reviews.store', $shop), $this->validPayload())->assertNotFound();
        }

        $this->assertDatabaseCount('coffee_shop_reviews', 0);
    }

    public function test_review_submissions_are_rate_limited_per_ip(): void
    {
        RateLimiter::clear('127.0.0.1');
        $shop = $this->publishedShop();

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('coffee-shops.reviews.store', $shop), $this->validPayload())->assertRedirect();
        }

        $this->post(route('coffee-shops.reviews.store', $shop), $this->validPayload())->assertTooManyRequests();
        $this->assertDatabaseCount('coffee_shop_reviews', 5);
    }

    /** @param array<string, mixed> $attributes */
    private function publishedShop(array $attributes = []): CoffeeShop
    {
        return CoffeeShop::factory()->create([...$attributes, 'status' => 'active', 'verification_status' => 'verified']);
    }

    /** @param array<string, mixed> $overrides */
    /** @return array<string, mixed> */
    private function validPayload(array $overrides = []): array
    {
        return [
            'name' => 'Nadia Pengunjung',
            'email' => 'nadia.rahasia@example.com',
            'rating' => 4,
            'comment' => 'Kopinya enak sekali dan baristanya ramah.',
            'suggestion' => 'Tambah colokan listrik di area indoor.',
            ...$overrides,
        ];
    }
}
