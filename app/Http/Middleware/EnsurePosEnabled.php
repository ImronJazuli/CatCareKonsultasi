<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePosEnabled
{
    /**
     * Tolak akses ke modul Kasir POS saat flag config('catcare.pos_enabled') bernilai false.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('catcare.pos_enabled', false)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Modul Kasir POS dan transaksi toko sedang dinonaktifkan.',
                ], 403);
            }

            abort(403, 'Modul Kasir POS dan transaksi toko sedang dinonaktifkan.');
        }

        return $next($request);
    }
}
