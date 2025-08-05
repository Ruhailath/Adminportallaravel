<?php

namespace App\Http\Middleware;

use Closure;

class CheckUserLogedIn
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(auth()->check()) {
            // User is logged in, proceed with the request
            return $next($request);
        } else {
            // User is not logged in, redirect to login page with an error message
            return redirect()->route('login')->with('error', 'You must be logged in to access this page.');
        }
 
    }
}
