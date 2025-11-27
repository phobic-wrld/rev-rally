<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. If not logged in, go to login
        if (! Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // 2. If the user has the correct role, let them pass
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // 3. FIX: If a 'user' tries to access 'admin' pages, 
        // don't error out. Just send them to their own dashboard.
        if ($user->role === 'user') {
            return redirect()->route('dashboard');
        }

        // 4. If they are an Admin trying to access something else (rare), 
        // or if role is unknown, then show 403.
        abort(403, 'Unauthorized action.');
    }
}