<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Services\ErrorTrackingService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class GraduationSecurityAndErrorTest extends TestCase
{
    public function test_security_headers_are_attached_to_responses(): void
    {
        $response = $this->get(route('student.login'));

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_friendly_404_page_is_rendered_without_technical_trace(): void
    {
        $response = $this->get('/portal-wisuda/halaman-tidak-ada-xyz');

        $response->assertStatus(404);
        $response->assertSee('Halaman Tidak Ditemukan');
        $response->assertSee('Kembali ke Portal Mahasiswa');
        $response->assertDontSee('Stack trace');
    }

    public function test_friendly_500_page_hides_technical_message_and_shows_reference_code(): void
    {
        Route::middleware('web')->get('/portal-wisuda/_test-error-500', function () {
            throw new \RuntimeException('SUPER_SECRET_SQL_INTERNAL_DETAILS');
        });

        $response = $this->get('/portal-wisuda/_test-error-500');

        $response->assertStatus(500);
        $response->assertSee('Maaf, Terjadi Gangguan Sementara');
        $response->assertSee('ERR_');
        $response->assertDontSee('SUPER_SECRET_SQL_INTERNAL_DETAILS');
    }

    public function test_student_login_rate_limiter_blocks_excessive_attempts_with_friendly_429(): void
    {
        $nim = '1705629999';
        RateLimiter::clear(strtolower($nim) . '|127.0.0.1');

        for ($i = 0; $i < 6; $i++) {
            $this->post(route('student.login.submit'), [
                'nim' => $nim,
                'password' => 'salah-password',
            ]);
        }

        $blocked = $this->post(route('student.login.submit'), [
            'nim' => $nim,
            'password' => 'salah-password',
        ]);

        $blocked->assertStatus(429);
        $blocked->assertSee('Mohon Tunggu Sebentar');
    }

    public function test_error_tracking_service_tags_student_portal_and_nim(): void
    {
        $student = new Student([
            'nim' => '1705621088',
            'name' => 'Mahasiswa Uji',
            'is_active' => true,
        ]);
        $student->id = 888;
        $this->actingAs($student, 'student');

        $errorId = ErrorTrackingService::logError(
            new \RuntimeException('Test student error'),
            'StudentTestContext',
            ['portal' => 'student']
        );

        $logged = ErrorTrackingService::getErrorById($errorId);

        $this->assertNotNull($logged);
        $this->assertSame('student', $logged['portal']);
        $this->assertSame('1705621088', $logged['student_nim']);
        $this->assertStringContainsString('1705621088', $logged['user_name']);
    }
}
