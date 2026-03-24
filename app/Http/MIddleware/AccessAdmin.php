<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\UserAccess;



use App\Enums\AccessTokens;
use Illuminate\Http\Request;

class AccessAdmin
{
    /**
     * -------------------------------------------------------------------------
     *  AccessAdmin Middleware
     * -------------------------------------------------------------------------
     *  Protects admin routes by enforcing Token‑based access control.
     *
     *  This middleware ensures that:
     *      • The request is authenticated (Sanctum or session)
     *      • The "ADMIN" access token defined in AccessTokens is active
     *      • The authenticated user owns a valid, non‑expired, active
     *        UserAccess entry for that token
     *
     *  Only users who meet all conditions are allowed to access admin routes.
     *  All other requests receive a 401 Unauthorized response.
     *
     *  Related:
     *      - Enum:  AccessTokens::ADMIN
     *      - Model: UserAccess::getValidUserAccessToken()
     *      - Routes: /routes/web/admin.php
     *
     *  This middleware is the primary enforcement layer for all admin‑level
     *  features located under /Controllers/Admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure                  $next
     * @return \Illuminate\Http\JsonResponse|\Closure
     */

    public function handle(Request $request, Closure $next)
    {   
        // No user → not authenticated
        $user = $request->user();
        if (! $user) {
            return response()->json([
                'message' => 'Unauthorized.'
            ], 401);
        }
        
        // Check if Token is active
        $accessToken = AccessTokens::ADMIN->getToken();
        if($accessToken && UserAccess::getValidUserAccessToken($user->id, $accessToken)) {
            return $next($request); 
        }

        return response()->json([
            'status' => 'invalid_access_token',
            'message' => "Token is invalid."
        ], 401);   
    }
}
