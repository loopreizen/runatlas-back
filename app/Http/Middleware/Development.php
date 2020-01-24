<?php

namespace App\Http\Middleware;

use Closure;

class Development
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
        if (config('app.env') === 'production' || config('app.env') === 'display') {
            return $next($request);
        }else if($request->ip() === '185.37.22.2' || $request->ip() === '185.37.22.5' || $request->ip() === '163.158.143.75'){
            return $next($request);
        }else{
            return abort(403);
        }
    }
}
