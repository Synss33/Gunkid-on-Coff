<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $userId = $request->user()?->getAuthIdentifier();
        if ($userId !== null && User::query()->whereKey($userId)->where('role', 'admin')->where('is_active', true)->exists()) {
            return to_route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function store(AdminLoginRequest $request): RedirectResponse
    {
        $credentials = [...$request->safe()->only(['email', 'password']), 'role' => 'admin', 'is_active' => true];

        if (! Auth::attempt($credentials)) {
            AuditLog::create(['action' => 'admin.login_failed', 'auditable_type' => User::class]);

            throw ValidationException::withMessages(['email' => 'Email atau kata sandi tidak sesuai, atau akun tidak memiliki akses admin aktif.']);
        }

        $request->session()->regenerate();
        $user = $request->user();
        AuditLog::create(['user_id' => $user->id, 'action' => 'admin.login', 'auditable_type' => User::class, 'auditable_id' => $user->id]);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        AuditLog::create(['user_id' => $user->id, 'action' => 'admin.logout', 'auditable_type' => User::class, 'auditable_id' => $user->id]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('admin.login')->with('status', 'Anda telah keluar dari panel admin.');
    }
}
