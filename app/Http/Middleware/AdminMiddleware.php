<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->guest(route('login'));
        }

        if (!auth()->user()->admin) {
            abort(404, 'Only admin can access to backend.');
        }

        $expiresAt = $request->session()->get('admin_login_expires_at');
        if (!$expiresAt || now()->timestamp >= $expiresAt) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('status', 'Your session expired. Please log in again.');
        }

        return $next($request);
    }
}
