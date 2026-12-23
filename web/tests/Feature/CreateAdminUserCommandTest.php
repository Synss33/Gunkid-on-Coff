<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminUserCommandTest extends TestCase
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

    public function test_admin_creation_prompts_for_and_hashes_a_password(): void
    {
        $password = 'LocalAdminPass2026!';
        $this->artisan('admin:create', ['--name' => 'Local Admin', '--email' => 'local-admin@example.test'])
            ->expectsQuestion('Kata sandi (minimal 12 karakter)', $password)
            ->expectsQuestion('Ulangi kata sandi', $password)
            ->expectsOutputToContain('Admin aktif berhasil dibuat.')
            ->assertSuccessful();

        $admin = User::query()->where('email', 'local-admin@example.test')->firstOrFail();
        $this->assertTrue($admin->isActiveAdmin());
        $this->assertNotSame($password, $admin->password);
        $this->assertTrue(Hash::check($password, $admin->password));
        $this->assertDatabaseHas('audit_logs', ['action' => 'admin.created', 'user_id' => $admin->id]);
    }

    public function test_admin_creation_never_overwrites_an_existing_account(): void
    {
        $existing = User::factory()->create(['email' => 'existing@example.test', 'role' => 'viewer', 'is_active' => false]);
        $originalPassword = $existing->password;

        $this->artisan('admin:create', ['--name' => 'Replacement', '--email' => $existing->email])
            ->expectsOutputToContain('Nama/email tidak valid atau email sudah digunakan.')
            ->assertFailed();

        $this->assertSame($originalPassword, $existing->fresh()->password);
        $this->assertFalse($existing->fresh()->isActiveAdmin());
    }

    public function test_main_seeder_does_not_create_an_admin_account(): void
    {
        $this->seed();
        $this->assertDatabaseCount('users', 0);
        $this->assertFalse(User::query()->exists());
    }
}
