<?php

namespace App\Http\Middleware;

use Closure;

class Backend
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
        if (app()->environment('local')) {
            return $next($request);
        }

        if (!in_array($request->ip(), config('app.ip_whitelist'))) {
            return redirect()->route('exit');
        }

        return $next($request);
    }
}
