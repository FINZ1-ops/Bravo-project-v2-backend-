<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceJson
{
    public function handle(Request $request, Closure $next): Response
    {
        // Paksa semua request ke /api/* selalu terima JSON
        // Mencegah Laravel redirect ke halaman login HTML saat token tidak ada
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}
