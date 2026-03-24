<?php

namespace App\Http\Controllers\User;

use App\Models\UserAccess;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Collections\UserCollection;


class UserAccessController extends Controller
{
    /** -------------------------------------------------------------------------
     *  authorizeAccess()
     * -------------------------------------------------------------------------
     *  API endpoint for authenticated users (via Sanctum).
     *
     *  Purpose:
     *      - Returns the authenticated user's profile data
     *      - Returns all valid, active access-tokens assigned to the user
     *      - Used by the client to initialize a session and determine
     *        which app features the user is allowed to access.
     *
     *  Token Rules:
     *      - Only tokens validated by UserAccess::getValidUserAccessTokens()
     *        are returned (active, non-expired, quantity > 0).
     *      - Enum configuration (AccessTokens) overrides database entries.
     *
     *  Response:
     *      {
     *          "user": { ... },
     *          "access_tokens": [ ... ],
     *          "message": "Session started."
     *      }
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function authorizeAccess()
    {
        $user = Auth::user();
        $userCollection =  UserCollection::render_user($user);
        $userAccess = UserAccess::getValidUserAccessTokens($user->id)
            ->map(fn ($access) => UserCollection::render_user_access($access));

        return response()->json([
            'user' => $userCollection,
            'access_tokens' => $userAccess,
            'message' => "Session started."
        ], 200);
    }
}