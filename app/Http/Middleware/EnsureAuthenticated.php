<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authenticatedId = $request->session()->get('authenticated_user_id');

        if (! Auth::check() || $authenticatedId !== Auth::id()) {
            Auth::logout();
            $request->session()->forget('authenticated_user_id');

            return redirect()->route('login');
        }

        return $next($request);
    }
}
