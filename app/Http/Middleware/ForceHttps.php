<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class ForceHttps
{
    // Only on the live server, so localhost keeps working over http
    public function handle(Request $request, Closure $next)
    {
        if (app()->environment('production')) {
            if (! $request->secure()) {
                return redirect()->secure($request->getRequestUri(), 301);
            }
            URL::forceScheme('https');
        }

        return $next($request);
    }
}
