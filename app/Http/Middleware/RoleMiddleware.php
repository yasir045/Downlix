<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $roles)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Multiple roles support (admin|publisher|user)
        $rolesArray = explode('|', $roles);

        // Check if user role is allowed
        if (!in_array(Auth::user()->role, $rolesArray)) {
            abort(403, 'Unauthorized access'); // Forbidden
        }

        return $next($request);
    }
}
