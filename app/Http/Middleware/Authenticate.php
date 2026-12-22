<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        $studentDomain = config('portal.student_domain');
        if (
            $request->routeIs('student.*')
            || ($studentDomain && strcasecmp($request->getHost(), $studentDomain) === 0)
        ) {
            return route('student.login');
        }

        return route('login');
    }
}
