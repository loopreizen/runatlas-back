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

        if ($request->ip() == '143.178.44.168'){
            return $next($request);
        # IP NICK
        }elseif ($request->ip() == '84.26.216.208'){
            return $next($request);

        }elseif ($request->ip() !== '185.37.22.2') {
            return redirect()->route('exit');
        }
        return $next($request);
    }
}
