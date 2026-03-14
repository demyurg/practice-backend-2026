<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Http\Responses\ApiResponse;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private readonly JwtService $jwtService)
    {
    }

    public function register(RegisterRequest $request)
    {
        $user = User::query()->create($request->validated());
        $token = $this->jwtService->issueToken($user);

        return ApiResponse::success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => UserResource::make($user),
        ], 'Пользователь зарегистрирован.', 201);
    }

    public function login(LoginRequest $request)
    {
        $validated = $request->validated();

        /** @var User|null $user */
        $user = User::query()
            ->where('email', $validated['email'])
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return ApiResponse::error('Неверный email или пароль.', 401);
        }

        $token = $this->jwtService->issueToken($user);

        return ApiResponse::success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => UserResource::make($user),
        ], 'Вход выполнен.');
    }

    public function me()
    {
        return ApiResponse::success(
            UserResource::make(auth()->user()),
            'Текущий пользователь получен.'
        );
    }
}
