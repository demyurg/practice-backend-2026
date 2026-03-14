<?php

namespace App\Http\Middleware;

use App\Http\Responses\ApiResponse;
use App\Services\JwtService;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateWithJwt
{
    public function __construct(private readonly JwtService $jwtService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return ApiResponse::error('Требуется Bearer JWT.', 401);
        }

        try {
            $user = $this->jwtService->resolveUser($token);
        } catch (AuthenticationException $exception) {
            return ApiResponse::error($exception->getMessage(), 401);
        }

        auth()->setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
