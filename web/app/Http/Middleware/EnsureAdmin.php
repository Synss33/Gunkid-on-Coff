<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $userId = $request->user()?->getAuthIdentifier();
        $isActiveAdmin = $userId !== null && User::query()
            ->whereKey($userId)
            ->where('role', 'admin')
            ->where('is_active', true)
            ->exists();

        abort_unless($isActiveAdmin, 403, 'Akses hanya tersedia untuk admin aktif.');

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
