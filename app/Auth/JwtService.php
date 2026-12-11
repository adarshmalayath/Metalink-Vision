<?php

namespace App\Auth;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\Cookie;
use Throwable;

/**
 * Issues and verifies the HS256 JWT that keeps a user logged in.
 * The token travels in an httpOnly, SameSite=Lax cookie, so page scripts can't read it.
 */
class JwtService
{
    public function issue(int $userId, string $name, bool $remember = false): string
    {
        $now = time();

        return JWT::encode([
            'iss' => config('mvauth.jwt_issuer'),
            'sub' => (string) $userId,
            'name' => $name,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + 60 * $this->ttl($remember),
            'jti' => (string) Str::uuid(),
        ], $this->secret(), 'HS256');
    }

    /** @return array<string, mixed>|null claims, or null when missing/invalid/expired */
    public function verify(?string $token): ?array
    {
        if (! $token) {
            return null;
        }

        try {
            $claims = (array) JWT::decode($token, new Key($this->secret(), 'HS256'));
        } catch (Throwable) {
            return null;
        }

        return ($claims['iss'] ?? null) === config('mvauth.jwt_issuer') ? $claims : null;
    }

    public function cookie(string $token, bool $remember = false): Cookie
    {
        return cookie(config('mvauth.cookie'), $token, $this->ttl($remember), '/', null, request()->isSecure(), true, false, 'lax');
    }

    public function forget(): Cookie
    {
        return cookie()->forget(config('mvauth.cookie'));
    }

    private function ttl(bool $remember): int
    {
        return $remember ? config('mvauth.jwt_remember_minutes') : config('mvauth.jwt_ttl_minutes');
    }

    private function secret(): string
    {
        $secret = (string) config('mvauth.jwt_secret');

        if (strlen($secret) < 32) {
            throw new RuntimeException('JWT_SECRET must be at least 32 characters.');
        }

        return $secret;
    }
}
