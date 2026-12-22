<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk memastikan akun user yang sedang login masih berstatus aktif.
 * Jika akun dinonaktifkan oleh admin saat sesi masih berlangsung, user akan
 * otomatis di-logout pada request berikutnya.
 */
class EnsureUserIsActive
{
    private const INACTIVE_MESSAGE = 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.';

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('web')->user();

        if ($user && !$user->is_active) {
            Log::warning('Deactivated user session terminated', [
                'user_id' => $user->id,
                'route'   => $request->route()?->getName(),
                'ip'      => $request->ip(),
            ]);

            Auth::guard('web')->logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => self::INACTIVE_MESSAGE,
                ], Response::HTTP_FORBIDDEN);
            }

            return redirect()
                ->route('login')
                ->withErrors(['login' => self::INACTIVE_MESSAGE]);
        }

        return $next($request);
    }
}
