<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk memeriksa role user
 */
class RoleMiddleware
{
    private const UNAUTHORIZED_MESSAGE = 'Anda tidak memiliki akses ke halaman tersebut.';
    private const ERROR_MESSAGE = 'Terjadi kesalahan saat memeriksa hak akses.';

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        try {
            // Cek apakah user sudah login
            if (!Auth::check()) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'message' => 'Silakan login terlebih dahulu.',
                    ], Response::HTTP_UNAUTHORIZED);
                }

                return redirect()->route('login');
            }

            // Support dua cara penulisan:
            // 1. 'role:admin,operator' → Laravel kirim sebagai satu string "admin,operator"
            // 2. 'role:admin:operator' → Laravel kirim sebagai array ["admin", "operator"]
            $allowedRoles = [];
            foreach ($roles as $role) {
                foreach (explode(',', $role) as $r) {
                    $allowedRoles[] = trim($r);
                }
            }

            $userRole = Auth::user()->role;

            // Cek apakah role user ada dalam daftar yang diizinkan
            if (!in_array($userRole, $allowedRoles, true)) {
                Log::warning('Unauthorized access attempt', [
                    'user_id'        => Auth::id(),
                    'user_role'      => $userRole,
                    'required_roles' => $allowedRoles,
                    'route'          => $request->route()?->getName(),
                    'ip'             => $request->ip(),
                ]);

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'message' => self::UNAUTHORIZED_MESSAGE,
                    ], Response::HTTP_FORBIDDEN);
                }

                return redirect()->route('switcher')
                    ->with('error', self::UNAUTHORIZED_MESSAGE);
            }

            return $next($request);
        } catch (\Throwable $e) {
            Log::error('Role middleware error', [
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
                'user_id' => Auth::id() ?? null,
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => self::ERROR_MESSAGE,
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            return redirect()->route('switcher')
                ->with('error', self::ERROR_MESSAGE);
        }
    }
}
