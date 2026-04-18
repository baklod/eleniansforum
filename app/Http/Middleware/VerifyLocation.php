<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyLocation
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Allow admins to bypass the location check entirely
        if (auth()->check() && auth()->user()->is_admin) {
            return $next($request);
        }

        // Allow access to the verification routes
        if ($request->is('verify-location') || $request->is('verify-location/*') || $request->is('reports')) {
            return $next($request);
        }

        $verifiedStatus = $request->session()->get('location_verified');
        
        // If not strictly verified as true, redirect to verification page
        if ($verifiedStatus !== true) {
            return redirect()->route('verify.location');
        }

        return $next($request);
    }
}
