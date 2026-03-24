<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtVerify
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            auth('api')->user();
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Token tidak valid atau belum login'
            ], 401);
        }
        return $next($request);
    }
}