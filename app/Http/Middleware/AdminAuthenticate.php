<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class AdminAuthenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Check if the request is for the admin panel
        if ($request->is('admin*')) {
            return route('admin.login');
        }

        // For other requests, we might want to return null to let Laravel handle it
        // or redirect to a public login page if you have one
        return null;
    }
}
