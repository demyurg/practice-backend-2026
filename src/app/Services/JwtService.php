<?php

namespace App\Services;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class JwtService
{
    public function issueToken(User $user): string
    {
        $issuedAt = CarbonImmutable::now();
        $expiresAt = $issuedAt->addMinutes(config('jwt.ttl'));

        $header = [
            'alg' => config('jwt.algo'),
            'typ' => 'JWT',
        ];

        $payload = [
            'iss' => config('jwt.issuer'),
            'sub' => $user->getKey(),
            'iat' => $issuedAt->timestamp,
            'exp' => $expiresAt->timestamp,
            'jti' => (string) Str::uuid(),
        ];

        $encodedHeader = $this->base64UrlEncode(json_encode($header, JSON_THROW_ON_ERROR));
        $encodedPayload = $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));
        $signature = $this->sign($encodedHeader.'.'.$encodedPayload);

        return $encodedHeader.'.'.$encodedPayload.'.'.$signature;
    }

    /**
     * @return array<string, mixed>
     */
    public function decodeToken(string $token): array
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            throw new AuthenticationException('Некорректный формат JWT.');
        }

        [$encodedHeader, $encodedPayload, $signature] = $parts;
        $expectedSignature = $this->sign($encodedHeader.'.'.$encodedPayload);

        if (! hash_equals($expectedSignature, $signature)) {
            throw new AuthenticationException('Подпись JWT недействительна.');
        }

        $header = json_decode($this->base64UrlDecode($encodedHeader), true, 512, JSON_THROW_ON_ERROR);
        $payload = json_decode($this->base64UrlDecode($encodedPayload), true, 512, JSON_THROW_ON_ERROR);

        if (Arr::get($header, 'alg') !== config('jwt.algo')) {
            throw new AuthenticationException('Алгоритм JWT не поддерживается.');
        }

        if ((int) Arr::get($payload, 'exp', 0) < now()->timestamp) {
            throw new AuthenticationException('Срок действия JWT истёк.');
        }

        return $payload;
    }

    public function resolveUser(string $token): User
    {
        $payload = $this->decodeToken($token);
        $user = User::query()->find($payload['sub'] ?? null);

        if (! $user) {
            throw new AuthenticationException('Пользователь из JWT не найден.');
        }

        return $user;
    }

    private function sign(string $data): string
    {
        $secret = (string) config('jwt.secret');

        if ($secret === '') {
            throw new AuthenticationException('JWT secret не настроен.');
        }

        return $this->base64UrlEncode(hash_hmac('sha256', $data, $secret, true));
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        $padding = 4 - (strlen($value) % 4);

        if ($padding < 4) {
            $value .= str_repeat('=', $padding);
        }

        return base64_decode(strtr($value, '-_', '+/'));
    }
}
