<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class SecurityMiddlewareTest extends TestCase
{
    private function makeUser(array $overrides = []): User
    {
        $user = new User(array_merge([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'username' => 'testuser',
            'password' => bcrypt('password'),
            'role' => 'operator',
            'is_active' => true,
            'can_access_letters' => false,
            'can_access_archives' => false,
            'can_access_legalizations' => false,
            'can_access_room_reservations' => false,
            'can_access_certificates' => false,
            'can_access_letter_studio' => false,
            'can_access_interns' => false,
            'can_access_link_hub' => false,
        ], $overrides));

        $user->id = $overrides['id'] ?? 99999;

        return $user;
    }

    public function test_active_user_can_access_authenticated_route(): void
    {
        $user = $this->makeUser(['is_active' => true]);

        $response = $this->actingAs($user)->get(route('switcher'));

        $response->assertOk();
        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_user_is_logged_out_and_redirected_to_login_on_web_request(): void
    {
        $user = $this->makeUser(['is_active' => false]);

        $response = $this->actingAs($user)->get(route('switcher'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_inactive_user_receives_json_403_and_is_logged_out_on_ajax_request(): void
    {
        $user = $this->makeUser(['is_active' => false]);

        $response = $this->actingAs($user)->getJson(route('switcher'));

        $response->assertStatus(403);
        $response->assertJson([
            'message' => 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.',
        ]);
        $this->assertGuest();
    }

    public function test_guest_can_still_access_public_routes(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('privacy-policy'))->assertOk();
    }

    public function test_debug_badge_route_is_removed(): void
    {
        $user = $this->makeUser(['role' => 'admin', 'is_active' => true]);

        $this->assertFalse(Route::has('debug.badge'));
        $this->actingAs($user)->get('/debug-badge')->assertNotFound();
    }

    public function test_role_middleware_redirects_unauthorized_web_request_to_switcher(): void
    {
        $viewer = $this->makeUser([
            'role' => 'viewer',
            'is_active' => true,
            'can_access_letters' => false,
        ]);

        $response = $this->actingAs($viewer)->get(route('admin.dashboard'));

        $response->assertRedirect(route('switcher'));
        $response->assertSessionHas('error', 'Anda tidak memiliki akses ke halaman tersebut.');
    }

    public function test_role_middleware_returns_json_403_for_unauthorized_ajax_request(): void
    {
        $viewer = $this->makeUser([
            'role' => 'viewer',
            'is_active' => true,
        ]);

        $response = $this->actingAs($viewer)->getJson(route('admin.dashboard'));

        $response->assertStatus(403);
        $response->assertJson([
            'message' => 'Anda tidak memiliki akses ke halaman tersebut.',
        ]);
    }

    public function test_app_layout_escapes_html_in_validation_errors(): void
    {
        $user = $this->makeUser(['is_active' => true]);
        $errorBag = new ViewErrorBag();
        $errorBag->put('default', new MessageBag([
            'error' => '<script>alert("xss")</script>',
        ]));

        $rendered = $this->actingAs($user)
            ->view('layouts.app', ['errors' => $errorBag]);

        $rendered->assertDontSee('<script>alert("xss")</script>', false);
        $rendered->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }
}
