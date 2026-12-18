<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->isActive()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun Anda sedang dinonaktifkan oleh Administrator.',
                ], 403);
            }

            abort(403, 'Akun Anda sedang dinonaktifkan oleh Administrator.');
        }

        if ($user->isKasir() && ! config('catcare.pos_enabled', false)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Peran kasir dinonaktifkan saat modul Kasir POS dimatikan.',
                ], 403);
            }

            abort(403, 'Peran kasir dinonaktifkan saat modul Kasir POS dimatikan.');
        }

        if (! in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Anda tidak memiliki akses ke halaman atau tindakan ini.',
                ], 403);
            }

            abort(403, 'Akses ditolak. Halaman ini khusus untuk peran yang berwenang.');
        }

        return $next($request);
    }
}
