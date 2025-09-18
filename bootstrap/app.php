<?php

use App\Http\Middleware\JwtMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tymon\JWTAuth\Exceptions\InvalidClaimException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\PayloadException;
use Tymon\JWTAuth\Exceptions\TokenBlacklistedException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\UserNotDefinedException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // $middleware->append(JwtMiddleware::class);
        $middleware->api(prepend: [
            JwtMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->context(function (Throwable $e) {
            return ['request' => request()->ip()];
        })->render(function (Throwable $e, Request $request) {
            if ($request->is('api/*')) {
                switch (true) {
                    case $e instanceof HttpException:
                        $message = $e->getMessage();
                        $httpCode = $e->getStatusCode();
                        break;
                    case $e instanceof JWTException ||
                        $e instanceof InvalidClaimException ||
                        $e instanceof PayloadException ||
                        $e instanceof TokenBlacklistedException ||
                        $e instanceof TokenExpiredException ||
                        $e instanceof TokenInvalidException ||
                        $e instanceof UserNotDefinedException:

                        $message = $e->getMessage();
                        $httpCode = 401;
                        break;
                    case $e instanceof ValidationException:
                        $message = $e->getMessage();
                        $httpCode = $e->status ?? 422;
                        break;
                    default:
                        $message = $e->getMessage() ?? 'Internal Server Error';
                        $httpCode = 500;
                        break;
                }
                $return = [
                    'message' => $message,
                ];
                if (config('app.debug') === true) {
                    $return['trace'] = $e->getTraceAsString();
                }
                return response()->json($return, $httpCode);
            }
        });
    })->create();
