<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Support multiple roles separated by `|`, e.g. role:teacher|admin
        $allowed = array_map('trim', explode('|', $role));

        if (! in_array(Auth::user()->role, $allowed, true)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
