<?php

namespace Tests\Feature;

use App\Models\CoffeeShop;
use App\Models\ReferencePoint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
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

    public function test_login_is_public_but_dashboard_requires_an_active_admin(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Masuk admin');
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_only_active_admin_accounts_can_sign_in(): void
    {
        $inactiveAdmin = User::factory()->create(['role' => 'admin', 'is_active' => false]);
        $this->from('/admin/login')->post('/admin/login', [
            'email' => $inactiveAdmin->email,
            'password' => 'password',
        ])->assertRedirect('/admin/login')->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', ['action' => 'admin.login_failed', 'user_id' => null]);

        $viewer = User::factory()->create(['role' => 'viewer', 'is_active' => true]);
        $this->post('/admin/login', ['email' => $viewer->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_active_admin_can_sign_in_view_dashboard_and_sign_out(): void
    {
        $admin = User::factory()->activeAdmin()->create();

        $this->post('/admin/login', ['email' => strtoupper($admin->email), 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertSee('Dashboard')
            ->assertSee('Belum ada kedai yang terdaftar.');

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->assertDatabaseHas('audit_logs', ['action' => 'admin.login', 'user_id' => $admin->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'admin.logout', 'user_id' => $admin->id]);
    }

    public function test_disabling_an_admin_revokes_an_existing_session(): void
    {
        $admin = User::factory()->activeAdmin()->create();
        $this->actingAs($admin);
        DB::table('users')->where('id', $admin->id)->update(['is_active' => false]);

        $this->get('/admin')->assertForbidden();
        $this->assertAuthenticatedAs($admin);
    }

    public function test_disabled_admin_can_reauthenticate_as_another_active_admin(): void
    {
        $disabled = User::factory()->activeAdmin()->create();
        $replacement = User::factory()->activeAdmin()->create();
        $this->actingAs($disabled);
        DB::table('users')->where('id', $disabled->id)->update(['is_active' => false]);

        $this->get('/admin')->assertForbidden();
        $this->get('/admin/login')->assertOk();
        $this->post('/admin/login', ['email' => $replacement->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($replacement);
    }

    public function test_dashboard_shows_database_counts_and_reference_setup_state(): void
    {
        $admin = User::factory()->activeAdmin()->create();
        CoffeeShop::factory()->create(['status' => 'active', 'verification_status' => 'verified']);
        CoffeeShop::factory()->create(['status' => 'draft', 'verification_status' => 'pending']);
        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('Total kedai')
            ->assertSee('Kedai aktif')
            ->assertSee('Sumber data')
            ->assertSee('Data kedai dimasukkan melalui pengelolaan admin dan pemeriksaan lapangan.')
            ->assertSee('Belum ada titik acuan terverifikasi yang aktif.');

        ReferencePoint::factory()->create(['verification_status' => 'verified', 'is_current' => true]);
        $this->actingAs($admin)->get('/admin')->assertSee('Terverifikasi dan aktif untuk penilaian aksesibilitas.');
    }

    public function test_login_form_rejects_invalid_email_and_missing_password(): void
    {
        $this->from('/admin/login')
            ->post('/admin/login', ['email' => 'not-an-email', 'password' => ''])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_attempts_are_limited(): void
    {
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/admin/login', ['email' => 'unknown@example.test', 'password' => 'wrong-password'])
                ->assertSessionHasErrors('email');
        }

        $this->post('/admin/login', ['email' => 'unknown@example.test', 'password' => 'wrong-password'])
            ->assertTooManyRequests()
            ->assertSee('Terlalu banyak percobaan masuk.');
    }
}
