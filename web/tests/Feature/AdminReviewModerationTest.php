<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\CoffeeShop;
use App\Models\CoffeeShopReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminReviewModerationTest extends TestCase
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

    public function test_review_moderation_requires_an_active_admin(): void
    {
        $review = CoffeeShopReview::factory()->create();

        $this->get(route('admin.reviews.index'))->assertRedirect(route('admin.login'));
        $this->patch(route('admin.reviews.update', $review), ['status' => 'approved'])->assertRedirect(route('admin.login'));

        $viewer = User::factory()->create(['role' => 'viewer', 'is_active' => true]);

        $this->actingAs($viewer)->get(route('admin.reviews.index'))->assertForbidden();
        $this->actingAs($viewer)->patch(route('admin.reviews.update', $review), ['status' => 'approved'])->assertForbidden();

        $this->assertDatabaseHas('coffee_shop_reviews', ['id' => $review->id, 'status' => 'pending']);
    }

    public function test_active_admin_can_list_approve_reject_and_reopen_reviews_with_audit_log(): void
    {
        $admin = User::factory()->activeAdmin()->create();
        $shop = CoffeeShop::factory()->create([
            'name' => 'Kedai Ulasan',
            'status' => 'active',
            'verification_status' => 'verified',
        ]);
        $review = CoffeeShopReview::factory()->for($shop)->create([
            'name' => 'Sari Pengunjung',
            'email' => 'sari.rahasia@example.com',
            'rating' => 4,
            'comment' => 'Kopinya enak.',
            'suggestion' => 'Parkir diperluas.',
        ]);
        $approvedReview = CoffeeShopReview::factory()->for($shop)->approved()->create([
            'name' => 'Bima Pengunjung',
            'email' => 'bima.rahasia@example.com',
            'comment' => 'Ulasan lama yang sudah tampil.',
        ]);

        $this->actingAs($admin)->get(route('admin.reviews.index'))
            ->assertOk()
            ->assertSee('Ulasan pengunjung')
            ->assertSee('Sari Pengunjung')
            ->assertSee('sari.rahasia@example.com')
            ->assertSee('Kopinya enak.')
            ->assertSee('Parkir diperluas.')
            ->assertSee('Bima Pengunjung')
            ->assertSee('Menunggu');

        $this->actingAs($admin)->get(route('admin.reviews.index', ['status' => 'approved']))
            ->assertOk()
            ->assertSee('Bima Pengunjung')
            ->assertDontSee('Sari Pengunjung');

        $this->actingAs($admin)->patch(route('admin.reviews.update', $review), ['status' => 'approved'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $review->refresh();
        $this->assertSame('approved', $review->status);
        $this->assertSame($admin->id, $review->moderated_by);
        $this->assertNotNull($review->moderated_at);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'review.moderated',
            'auditable_type' => CoffeeShopReview::class,
            'auditable_id' => $review->id,
            'user_id' => $admin->id,
        ]);
        $auditLog = AuditLog::query()->where('action', 'review.moderated')->latest('id')->firstOrFail();
        $this->assertSame(['status' => 'pending'], $auditLog->old_values);
        $this->assertSame(['status' => 'approved'], $auditLog->new_values);
        $this->assertStringNotContainsString('sari.rahasia@example.com', json_encode($auditLog->toArray()));

        $this->get(route('coffee-shops.show', $shop))
            ->assertOk()
            ->assertSee('Sari Pengunjung')
            ->assertSee('Kopinya enak.')
            ->assertSee('4 dari 5 bintang')
            ->assertDontSee('sari.rahasia@example.com');

        $this->actingAs($admin)->patch(route('admin.reviews.update', $review), ['status' => 'rejected'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->get(route('coffee-shops.show', $shop))
            ->assertOk()
            ->assertDontSee('Kopinya enak.');

        $this->actingAs($admin)->patch(route('admin.reviews.update', $review), ['status' => 'pending'])
            ->assertRedirect();

        $review->refresh();
        $this->assertSame('pending', $review->status);
        $this->assertNull($review->moderated_by);
        $this->assertNull($review->moderated_at);
        $this->assertSame('approved', $approvedReview->fresh()->status);
    }

    public function test_moderation_rejects_an_unknown_status(): void
    {
        $admin = User::factory()->activeAdmin()->create();
        $review = CoffeeShopReview::factory()->create();

        $this->actingAs($admin)->patch(route('admin.reviews.update', $review), ['status' => 'published'])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('coffee_shop_reviews', ['id' => $review->id, 'status' => 'pending']);
    }
}
