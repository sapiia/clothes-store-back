<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        // For API requests, don't redirect - return null to send 401 response
        if ($request->is('api/*') || $request->expectsJson()) {
            return null;
        }

        return route('admin.login');
    }
}
