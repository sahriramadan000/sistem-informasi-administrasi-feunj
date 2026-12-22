<?php

namespace App\Exceptions;

use App\Services\ErrorTrackingService;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
        'new_password',
        'new_password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            if ($this->shouldReport($e)) {
                $context = class_basename($e);
                $additionalData = [
                    'route' => request()->route()?->getName(),
                    'method' => request()->method(),
                    'portal' => $this->isStudentPortalRequest(request()) ? 'student' : 'siadmin',
                ];

                $errorId = ErrorTrackingService::logError($e, $context, $additionalData);

                if (request()->hasSession()) {
                    session(['last_error_id' => $errorId]);
                }
            }
        });

        // 419 CSRF / Session Expired (Sadar-Portal)
        $this->renderable(function (TokenMismatchException $e, Request $request) {
            $isStudent = $this->isStudentPortalRequest($request);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Sesi halaman Anda telah berakhir. Silakan muat ulang halaman lalu coba kembali.',
                ], 419);
            }

            if ($isStudent && ($request->routeIs('student.logout') || str_ends_with($request->path(), '/logout'))) {
                auth('student')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('student.login')->with('success', 'Anda telah keluar dari portal.');
            }

            if ($request->is('logout')) {
                auth('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
            }

            return redirect()->back()->with('error', 'Sesi halaman Anda telah berakhir. Silakan muat ulang halaman dan coba lagi.');
        });

        // 429 Rate Limit (Anti-Spam / Anti-Brute-Force dengan bahasa ramah)
        $this->renderable(function (ThrottleRequestsException $e, Request $request) {
            $retryAfter = (int) ($e->getHeaders()['Retry-After'] ?? 60);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => "Terlalu banyak permintaan dalam waktu singkat. Silakan tunggu sekitar {$retryAfter} detik lalu coba lagi.",
                    'retry_after' => $retryAfter,
                ], 429, $e->getHeaders());
            }

            return response()->view('errors.429', [
                'retry_after' => $retryAfter,
                'is_student_portal' => $this->isStudentPortalRequest($request),
            ], 429, $e->getHeaders());
        });

        // 422 Validation Exception
        $this->renderable(function (ValidationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Periksa kembali data yang Anda masukkan.',
                    'errors' => $e->errors(),
                ], 422);
            }

            return redirect()->back()->withErrors($e->errors())->withInput($request->except($this->dontFlash));
        });

        // 403 / 404 / 503 HTTP Exceptions — selalu tampilkan halaman ramah Bahasa Indonesia
        $this->renderable(function (HttpExceptionInterface $e, Request $request) {
            $status = $e->getStatusCode();
            if (!in_array($status, [403, 404, 419, 503], true)) {
                return null;
            }

            $friendlyMessages = [
                403 => 'Anda tidak memiliki izin untuk membuka halaman atau melakukan tindakan ini.',
                404 => 'Halaman atau berkas yang Anda cari tidak ditemukan atau sudah dipindahkan.',
                419 => 'Sesi halaman Anda telah berakhir. Silakan muat ulang halaman lalu coba kembali.',
                503 => 'Sistem sedang dalam pemeliharaan berkala. Silakan coba beberapa saat lagi.',
            ];

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => $friendlyMessages[$status],
                ], $status);
            }

            return response()->view("errors.{$status}", [
                'is_student_portal' => $this->isStudentPortalRequest($request),
            ], $status);
        });

        // 500 Fallback untuk error tak terduga — tidak pernah membocorkan pesan teknis
        $this->renderable(function (Throwable $e, Request $request) {
            if ($this->shouldReport($e)
                && !($e instanceof TokenMismatchException)
                && !($e instanceof ValidationException)
                && !($e instanceof ThrottleRequestsException)
                && !($e instanceof HttpExceptionInterface)
            ) {
                $errorId = session('last_error_id', 'ERR_' . now()->format('YmdHis'));

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'message' => 'Maaf, terjadi gangguan sementara pada sistem. Silakan coba lagi beberapa saat atau hubungi admin dengan kode referensi berikut.',
                        'error_id' => $errorId,
                    ], 500);
                }

                return response()->view('errors.500', [
                    'error_id' => $errorId,
                    'is_student_portal' => $this->isStudentPortalRequest($request),
                ], 500);
            }
        });
    }

    private function isStudentPortalRequest(?Request $request): bool
    {
        if (!$request) {
            return false;
        }

        $studentDomain = config('portal.student_domain');
        $studentPrefix = trim((string) config('portal.student_prefix', 'portal-wisuda'), '/');

        return auth('student')->check()
            || $request->routeIs('student.*')
            || ($studentDomain && strcasecmp($request->getHost(), $studentDomain) === 0)
            || ($studentPrefix !== '' && ($request->is($studentPrefix) || $request->is($studentPrefix . '/*')));
    }
}
