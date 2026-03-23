<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;

class AuthController extends Controller
{
    use ApiResponse;

    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'] ?? UserRole::USER->value,
        ]);

        $token = JWTAuth::fromUser($user);

        return $this->success([
            'token' => $token,
            'token_type' => 'bearer',
            'user' => $user,
        ], 'Пользователь успешно зарегистрирован.', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        if (!$token = auth('api')->attempt($credentials)) {
            return $this->error('Неверный email или пароль.', 401);
        }

        return $this->success([
            'token' => $token,
            'token_type' => 'bearer',
            'user' => auth('api')->user(),
        ], 'Вход выполнен успешно.');
    }

    public function me(): JsonResponse
    {
        return $this->success(auth('api')->user(), 'Текущий пользователь.');
    }
}

