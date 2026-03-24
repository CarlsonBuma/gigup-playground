<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserCommunities;

class EnsureCommunityOwner
{
    public function handle(Request $request, Closure $next)
    {
        $communityId = $request->route('id');

        if ($communityId) {
            $community = UserCommunities::find($communityId);

            if (! $community || $community->user_id !== $request->user()->id) {
                return response()->json([
                    'message' => 'Unauthorized'
                ], 403);
            }

            // Attach the model to the request for controller use
            $request->attributes->set('community', $community);
        }

        return $next($request);
    }
}
