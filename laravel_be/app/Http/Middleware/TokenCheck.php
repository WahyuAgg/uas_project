<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TokenCheck
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $token = $user?->currentAccessToken();

        // Cek apakah token sudah kedaluwarsa (jika punya expired date)
        if ($token && $token->expires_at && $token->expires_at < Carbon::now()) {
            return response()->json(['message' => 'Token expired, silakan login kembali.'], 401);
        }

        // Lanjutkan request
        $response = $next($request);

        // Update last_used_at dan perpanjang expires_at (jika berlaku)
        if ($token) {
            $expiresAt = $token->expires_at;

            // Token permanen (expires_at null) tidak perlu diubah
            if ($expiresAt && $expiresAt->lessThan(Carbon::now()->addYear())) {
                $token->forceFill([
                    'last_used_at' => Carbon::now(),
                    'expires_at' => Carbon::now()->addHours(24)
                ])->save();
            } elseif ($expiresAt) {
                // Jika token punya expired date lebih dari 1 tahun, hanya update last_used_at
                $token->forceFill([
                    'last_used_at' => Carbon::now(),
                ])->save();
            }

            // Jika expires_at == null → jangan diapa-apakan (token permanen)
        }

        return $response;
    }
}
