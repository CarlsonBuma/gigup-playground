<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EmailIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // No user → not authenticated
        if (! $user) {
            return response()->json([
                'message' => 'Unauthorized.'
            ], 401);
        }

        // Email not verified
        if (is_null($user->email_verified_at)) {
            return response()->json([
                'status' => 'email_not_verified',
                'email' => $user->email,
                'message' => 'Please verify your email before accessing this resource.'
            ], 401);
        }

        return $next($request);
    }
}
