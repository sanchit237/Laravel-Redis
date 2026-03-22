<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Redis;

class AdvancedRateLimit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userId = $request->header('X-User-ID', 'guest');

        $key = "rate_limit:user:{$userId}";
        $limit = 10;
        $ttl = 60;

        $count = Redis::incr($key);

        if ($count == 1) {
            Redis::expire($key, $ttl);
        }

        if ($count > $limit) {
            return response()->json(['message' => 'Too Many Requests'], 429);
        }

        return $next($request);
    }
}
