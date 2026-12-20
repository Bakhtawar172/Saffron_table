<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class OpsAuth
{
    public function handle(Request $request, Closure $next, string $who = 'admin')
    {
        $ok = $who === 'admin'
            ? session('admin')
            : (session($who) || session('admin'));

        if (! $ok) {
            return redirect($who === 'admin' ? '/admin/login' : '/'.$who.'/login');
        }

        return $next($request);
    }
}
