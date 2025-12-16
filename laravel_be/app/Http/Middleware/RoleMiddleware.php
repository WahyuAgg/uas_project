<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     * @param mixed ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {

        $user = $request->user();

        // Jika tidak login
        if (!$user) {
            abort(403, 'Unauthorized, USER TIDAK TERDAFTAR');
        }

        // Periksa apakah role user sesuai salah satu role yang diberikan
        if (!in_array($user->role, $roles)) {
            abort(403, 'Unauthorized, USER TIDAK DIIZINKAN');
        }

        return $next($request);
    }
}
