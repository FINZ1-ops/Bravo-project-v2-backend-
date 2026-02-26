<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ApiLogger
{
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);

        $response = $next($request);

        $duration = round((microtime(true) - $start) * 1000, 2); // ms

        Log::channel('daily')->info('API Request', [
            'method'   => $request->method(),
            'url'      => $request->fullUrl(),
            'ip'       => $request->ip(),
            'user_id'  => optional($request->user())->id ?? 'guest',
            'status'   => $response->getStatusCode(),
            'duration' => $duration . 'ms',
        ]);

        return $response;
    }
}
