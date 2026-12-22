<?php

namespace Tests\Feature;

use App\Models\StudentSubmission;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class GraduationPhase4Test extends TestCase
{
    public function test_user_without_graduation_access_cannot_access_signing_studio_routes(): void
    {
        Route::bind('submission', function () {
            $sub = new StudentSubmission();
            $sub->id = 1;

            return $sub;
        });

        $user = new User([
            'name' => 'Operator Biasa',
            'role' => 'operator',
            'is_active' => true,
            'can_access_graduation' => false,
        ]);
        $user->id = 401;

        $this->actingAs($user)
            ->get(route('graduation.studio.show', ['submission' => 1]))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('graduation.studio.source', ['submission' => 1]))
            ->assertForbidden();

        $this->actingAs($user)
            ->postJson(route('graduation.studio.stamp', ['submission' => 1]))
            ->assertForbidden();

        $this->actingAs($user)
            ->postJson(route('graduation.studio.save', ['submission' => 1]))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_admin_login_on_signing_studio(): void
    {
        Route::bind('submission', function () {
            $sub = new StudentSubmission();
            $sub->id = 1;

            return $sub;
        });

        $this->get(route('graduation.studio.show', ['submission' => 1]))
            ->assertRedirect(route('login'));
    }
}
