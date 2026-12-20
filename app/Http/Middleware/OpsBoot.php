<?php

namespace App\Http\Middleware;

use App\Support\Cms;
use App\Support\Ops;
use Closure;
use Illuminate\Http\Request;

class OpsBoot
{
    public function handle(Request $request, Closure $next)
    {
        Ops::boot(); // Pakistan clock + make sure ops tables/columns exist
        Cms::boot(); // slideshow / blocks / faq tables + reservation email columns

        return $next($request);
    }
}
