<?php

namespace App\Http\Middleware;

use Closure;

class RedirectIfAuthenticated
{
    public function handle($request, Closure $next)
    {
        if ($request->session()->get('auth.logged_in')) {
            return redirect()->route('factory.stock.list');
        }

        return $next($request);
    }
}
