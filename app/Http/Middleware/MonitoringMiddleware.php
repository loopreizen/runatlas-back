<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Closure;

class MonitoringMiddleware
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
        $url = 'https://m2-d2-ops-dashboard-fa.azurewebsites.net/api/MonitorSites';

        try{
            $response = Http::withHeaders([
                'x-functions-key' => env('AZURE_FUNC_KEY')
            ])->post($url, [
                'userAgent' => $request->header('User-Agent'),
                'responseTime' => $request->server()['REQUEST_TIME_FLOAT'],
                'clientIp' => $request->ip(),
                'domainName' => 'Loopreizen.nl'
            ]);

           
            // var_dump($response->json());
        } catch (Exception $e){
            // var_dump($e);
        }

        return $next($request);
    }
}
