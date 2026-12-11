<?php

// Register / login settings. Secrets live only in .env (never in git).
return [
    // Database connection that holds the mv_users table and stored procedures.
    'connection' => env('AUTH_DB_CONNECTION', 'mysql'),

    // 64 hex chars = 32-byte key for AES-256 password encryption in MySQL (AES_ENCRYPT, aes-256-cbc).
    'aes_key' => env('AUTH_AES_KEY'),

    // HS256 signing secret for login JWTs (64 hex chars recommended).
    'jwt_secret' => env('JWT_SECRET'),
    'jwt_issuer' => env('APP_URL', 'http://localhost'),
    'jwt_ttl_minutes' => (int) env('JWT_TTL_MINUTES', 120),
    'jwt_remember_minutes' => (int) env('JWT_REMEMBER_MINUTES', 60 * 24 * 7),

    // httpOnly cookie that carries the JWT.
    'cookie' => 'mv_token',
];
