<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureKasirRole
{
    /**
     * Pastikan user yang login memiliki role kasir.
     * Jika kolom role belum ada di tabel users, middleware ini akan lolos (backward-compatible).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // Jika kolom role ada dan bukan kasir/admin, tolak
        if (isset($user->role) && !in_array($user->role, ['kasir', 'admin'])) {
            return response()->json(['message' => 'Unauthorized – Kasir only'], 403);
        }

        return $next($request);
    }
}
