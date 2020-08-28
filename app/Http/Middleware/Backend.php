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
        if ($request->ip() !== '185.37.22.2') {
            return redirect()->route('exit');
        }
<<<<<<< HEAD
=======
        if ($request->ip() !== '143.178.44.168'){
            return redirect()->route('exit');
        }
>>>>>>> parent of e3e8e1c... remove all
        return $next($request);
    }
}
