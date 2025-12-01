<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckAccess
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @param string $role
     * @return mixed
     */
    public function handle($request, Closure $next, $role = null)
    {
        // Redirect user if not authenticated or does not have proper role
        if ($role === 'user' && !Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        if ($role === 'admin' && !Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
