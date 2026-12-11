<?php

namespace App\Http\Middleware;

use App\Auth\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Lets the request through only with a valid JWT cookie; claims go in $request->attributes['jwt']. */
class AuthenticateWithJwt
{
    public function __construct(private JwtService $jwt) {}

    public function handle(Request $request, Closure $next): Response
    {
        $claims = $this->jwt->verify($request->cookie(config('mvauth.cookie')));

        if (! $claims) {
            return redirect()->guest(route('login'))->withCookie($this->jwt->forget());
        }

        $request->attributes->set('jwt', $claims);

        return $next($request);
    }
}
