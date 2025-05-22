<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class GuestTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $providedToken = $request->bearerToken(); // dari Authorization: Bearer <token>
        $key = env('TOKEN_SECRET_KEY', 'default_key');

        // Token valid untuk 5 menit terakhir
        $timeSlot = floor(time() / 300); // 300 detik = 5 menit
        $validToken = hash_hmac('sha256', $timeSlot, $key);
        $previousToken = hash_hmac('sha256', $timeSlot - 1, $key); // toleransi 5 menit sebelumnya

        if (!in_array($providedToken, [$validToken, $previousToken])) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
