<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ValidateLinkSignature
{
    public function handle(Request $request, Closure $next)
    {
        // Validate signed URL
        if ($request->hasValidSignature()) {
            return $next($request);
        }

        return response()->json([
            'message' => 'Invalid or expired token.'
        ], 401);
    }
}
