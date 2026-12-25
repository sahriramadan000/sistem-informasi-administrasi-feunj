<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('login', function (Request $request) {
            $identifier = strtolower(trim((string) $request->input('login', $request->input('email', ''))));

            return Limit::perMinute(5)->by($identifier . '|' . $request->ip());
        });

        RateLimiter::for('student-login', function (Request $request) {
            $nim = strtolower(trim((string) $request->input('nim', '')));

            return [
                Limit::perMinute(6)->by($nim . '|' . $request->ip()),
                Limit::perMinute(25)->by('student-login-ip:' . $request->ip()),
            ];
        });

        RateLimiter::for('student-portal', function (Request $request) {
            $key = $request->user('student')?->id ?: $request->ip();

            return Limit::perMinute(60)->by('student-portal:' . $key);
        });

        RateLimiter::for('student-upload', function (Request $request) {
            $key = $request->user('student')?->id ?: $request->ip();

            return Limit::perMinute(15)->by('student-upload:' . $key);
        });

        RateLimiter::for('student-download', function (Request $request) {
            $key = $request->user('student')?->id ?: $request->ip();

            return Limit::perMinute(25)->by('student-download:' . $key);
        });

        RateLimiter::for('student-account', function (Request $request) {
            $key = $request->user('student')?->id ?: $request->ip();

            return Limit::perMinute(10)->by('student-account:' . $key);
        });

        RateLimiter::for('graduation-heavy', function (Request $request) {
            $key = $request->user()?->id ?: $request->ip();

            return Limit::perMinute(20)->by('graduation-heavy:' . $key);
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Portal Mahasiswa: domain terpisah jika STUDENT_DOMAIN diisi, fallback prefix di lokal
            $studentDomain = config('portal.student_domain');
            $studentPrefix = config('portal.student_prefix', 'portal-wisuda');

            $studentRoutes = Route::middleware('web')->name('student.');
            if ($studentDomain) {
                $studentRoutes->domain($studentDomain);
            } else {
                $studentRoutes->prefix($studentPrefix);
            }
            $studentRoutes->group(base_path('routes/student.php'));

            // Portal SIADMIN: opsional ikat ke ADMIN_DOMAIN saat produksi multi-domain
            $adminDomain = config('portal.admin_domain');
            $webRoutes = Route::middleware('web');
            if ($adminDomain) {
                $webRoutes->domain($adminDomain);
            }
            $webRoutes->group(base_path('routes/web.php'));
        });
    }
}
