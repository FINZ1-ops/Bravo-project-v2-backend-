<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah login via Sanctum
        if (!$request->user()) {
            return response()->json([
                'message' => 'Unauthorized. Silakan login terlebih dahulu.',
            ], 401);
        }

        // Cek role
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Forbidden. Hanya admin yang bisa mengakses endpoint ini.',
            ], 403);
        }

        return $next($request);
    }
}
