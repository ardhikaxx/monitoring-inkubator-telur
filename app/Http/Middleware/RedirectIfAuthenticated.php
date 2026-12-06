<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authenticatedId = $request->session()->get('authenticated_user_id');

        if (Auth::check() && $authenticatedId === Auth::id()) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
