<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && $request->user()->verified === 0) {
            return response()->json(['message' => 'Access denied.'], 403);
        }

        return $next($request);
    }
}
