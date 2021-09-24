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

        $whitelist = [
            '143.178.44.168',
            '84.26.216.208', // STAGIAIR
            '185.37.22.2',
            '185.37.22.6',
            '77.248.97.166',
            '77.161.35.222'

        ];

        if (!in_array($request->ip(), $whitelist)) {
            return redirect()->route('exit');
        }

        return $next($request);
    }
}
