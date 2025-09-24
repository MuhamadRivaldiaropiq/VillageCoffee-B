<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->method() !== 'GET') {
            $user = $request->user();
            $key = $user ? 'User:' . $user->id : 'User:' . $request->ip();
            $max = 10;

            if (RateLimiter::tooManyAttempts($key, $max)) {
                return response()->json(['message' => 'Too Many Request, Please Try Again Later'], 429);
            }
            RateLimiter::hit($key, 60);
        }
        return $next($request);
    }
}
