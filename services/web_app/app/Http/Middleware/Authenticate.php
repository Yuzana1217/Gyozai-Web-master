<?php

namespace App\Http\Middleware;

use Closure;

class Authenticate
{
    public function handle($request, Closure $next)
    {
        if (! $request->session()->get('auth.logged_in')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
