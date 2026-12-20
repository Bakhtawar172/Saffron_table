<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Honeypot
{
    // The "website" field is hidden from people, so only bots fill it in
    public function handle(Request $request, Closure $next)
    {
        abort_if($request->filled('website'), 422, 'Spam detected');

        return $next($request);
    }
}
