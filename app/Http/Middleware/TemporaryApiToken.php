<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TemporaryApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        // Middleware ini hanya boleh digunakan di lingkungan lokal.
        if (! app()->environment('local')) {
            return response()->json([
                'message' => 'Akses tidak diizinkan.'
            ], 403);
        }

        $token = config('services.temporary_api.token');

        if (
            empty($token) ||
            ! $request->bearerToken() ||
            ! hash_equals($token, $request->bearerToken())
        ) {
            return response()->json([
                'message' => 'Token tidak valid atau tidak tersedia.'
            ], 401);
        }

        return $next($request);
    }
}
