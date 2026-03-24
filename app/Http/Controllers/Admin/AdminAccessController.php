<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\UserAccess;
use App\Enums\AccessTokens;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Collections\UserCollection;

class AdminAccessController extends Controller
{
    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function loadUserAccess(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'string'],
        ]);

        if($user = User::where('email', $data['email'])->first()) {
            $userAccess = $user->has_access_tokens
                ->map(fn ($access) => UserCollection::render_user_access($access));
            
            return response()->json([
                'app_tokens' => AccessTokens::listAppTokens(1),   // Admin-Access-Domain
                'access_tokens' => $userAccess,
                'message' => 'User access loaded.',
            ], 200);
        }

        return response()->json([
            'message' => 'Email does not exist.',
        ], 422);
    }


    /**
     * Add user access
     * 
     * Restrictions:
     *  > Access upgrade to active subscriptions must be denied.
     *
     * @param Request $request
     * @return void
     */
    public function createUserAccess(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'string'],
            'access_token' => ['required', 'string'],
        ]);

        if($user = User::where('email', $data['email'])->first()) {

            if($access = AccessTokens::fromToken($data['access_token'])?->config()) {
                $accessEntry = UserAccess::grantAccess(
                    userId: $user->id,
                    accessToken: $access['token'],
                    quantity: $access['access_quantity'],
                    storageLimitGB: $access['storage_limit_gb'],
                    expirationDate: $access['expiration_date'],
                    message: 'created.by.admin',
                    status: 'access.granted'
                );

                return response()->json([
                    'access' => UserCollection::render_user_access($accessEntry),
                    'message' => 'Access granted.',
                ], 200);
            }
            
            return response()->json([
                'message' => 'Enums::AccessTokens missing.',
            ], 422);
        }

        return response()->json([
            'message' => 'No user found.',
        ], 422);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function updateUserAccess(Request $request)
    {
        $data = $request->validate([
            'access_id' => ['required', 'numeric'],
            'is_active' => ['required', 'boolean'],
        ]);

        UserAccess::find($data['access_id'])?->update([
            'is_active' => $data['is_active']
        ]);

        return response()->json([
            'message' => 'Access updated.',
        ], 200);
    }
}
