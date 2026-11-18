<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TemporaryApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        // Token wajib tersedia di environment.
        $token = config('services.temporary_api.token');

        // Semua environment wajib mengirim Bearer Token yang valid.
        if (
            empty($token) ||
            ! $request->bearerToken() ||
            ! hash_equals($token, $request->bearerToken())
        ) {
            return response()->json([
                'message' => 'Token tidak valid atau tidak tersedia.',
            ], 401);
        }

        return $next($request);
    }
}