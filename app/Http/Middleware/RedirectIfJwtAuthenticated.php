<?php

namespace App\Http\Middleware;

use App\Auth\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Sends already logged-in users from the login/register pages to the dashboard. */
class RedirectIfJwtAuthenticated
{
    public function __construct(private JwtService $jwt) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->jwt->verify($request->cookie(config('mvauth.cookie')))) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
