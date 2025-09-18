<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            // mencoba ambil token dan authenticate user
            $user = JWTAuth::parseToken()->authenticate();
        } catch (JWTException $e) {
            // token tidak ditemukan
            if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenInvalidException) {
                // return response()->json(['error' => 'Token Invalid'], 401);
                throw new TokenInvalidException('Token Invalid');
            } elseif ($e instanceof \Tymon\JWTAuth\Exceptions\TokenExpiredException) {
                // return response()->json(['error' => 'Token Expired'], 401);
                throw new TokenExpiredException('Token Expired');
            } else {
                // return response()->json(['error' => 'Token Not Provided'], 401);
                throw new JWTException('Token Not Provided');
            }
        }

        // optionally, kamu bisa cek role atau hak akses di sini:
        // if (! $user->hasRole('admin')) { ... }

        return $next($request);
    }
}
