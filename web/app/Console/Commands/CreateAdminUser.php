<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

#[Signature('admin:create {--name= : Nama admin} {--email= : Email admin}')]
#[Description('Buat admin aktif dengan kata sandi tersembunyi; tidak mengubah akun yang sudah ada')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Jalankan admin:create secara interaktif agar kata sandi dapat dimasukkan secara tersembunyi.');

            return self::FAILURE;
        }

        $name = $this->option('name') ?: $this->ask('Nama admin');
        $email = mb_strtolower(trim($this->option('email') ?: (string) $this->ask('Email admin')));
        $identity = Validator::make(['name' => $name, 'email' => $email], ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', 'unique:users,email']]);

        if ($identity->fails()) {
            $this->error('Nama/email tidak valid atau email sudah digunakan. Akun yang ada tidak diubah.');

            return self::FAILURE;
        }

        $password = $this->secret('Kata sandi (minimal 12 karakter)');
        $confirmation = $this->secret('Ulangi kata sandi');
        $validation = Validator::make(['password' => $password, 'password_confirmation' => $confirmation], ['password' => ['required', 'string', 'max:1024', 'confirmed', Password::min(12)]]);

        if ($validation->fails()) {
            $this->error('Kata sandi harus minimal 12 karakter dan konfirmasinya harus sama.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($name, $email, $password): void {
            $user = new User;
            $user->forceFill(['name' => $name, 'email' => $email, 'password' => $password, 'role' => 'admin', 'is_active' => true])->save();
            AuditLog::create(['user_id' => $user->id, 'action' => 'admin.created', 'auditable_type' => User::class, 'auditable_id' => $user->id, 'new_values' => ['role' => 'admin', 'is_active' => true]]);
        });

        $this->info('Admin aktif berhasil dibuat. Masuk melalui /admin/login.');

        return self::SUCCESS;
    }
}
