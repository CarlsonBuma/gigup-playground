<?php

namespace App\Http\Controllers\User;


use App\Http\Controllers\Controller;
use App\Models\Collections\UserCommunityCollection;
use App\Models\UserCommunities;
use App\Models\UserCommunityMemberships;
use Illuminate\Http\Request;

class CommunityMembershipController extends Controller
{
    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function index(Request $request)
    {
        $memberships = UserCommunityMemberships::with([
                'community' => function ($query) {
                    $query->withCount('has_users');
                }
            ])
            ->where('user_id', $request->user()->id)
            ->get()
            ->sortBy(fn ($pivot) => $pivot->community->name)
            ->map(function ($pivot) {
                $community = UserCommunityCollection::render_public_community($pivot->community);

                if ($community) {
                    $community['privacy_enabled'] = (bool) $pivot->privacy_enabled;
                }

                return $community;
            })
            ->filter()   // remove nulls from archived communities
            ->values();


        return response()->json([
            'memberships' => $memberships,
            'message' => 'memberships'
        ], 200);
    }


    /**
    * Undocumented function
    *
    * @param Request $request
    * @param string $token
    * @return void
    */
    public function join(Request $request, string $token)
    {
        $community = $request->attributes->get('community');
        $community = UserCommunities::where('access_token', $token)
            ->whereNull('archived_at')
            ->first();

        if($community) {
            UserCommunityMemberships::firstOrCreate([
                'user_id' => $request->user()->id,
                'community_id' => $community->id
            ]);

            return response()->json([
                'message' => 'membership.activated'
            ], 201);
        }

        return response()->json([
            'message' => 'Community does not exist.'
        ], 403);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $id
     * @return void
     */
    public function setPrivacy(Request $request, $id)
    {
        $validated = $request->validate([
            'privacy_enabled' => 'required|boolean',
        ]);

        UserCommunityMemberships::where([
            'user_id' => $request->user()->id,
            'community_id' => $id
        ])?->update([
            'privacy_enabled' => $validated['privacy_enabled']
        ]);

        return response()->json([
            'message' => 'membership.privacy.set'
        ], 200);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $id
     * @return void
     */
    public function delete(Request $request, $id)
    {
        UserCommunityMemberships::where([
            'user_id' => $request->user()->id,
            'community_id' => $id
        ])->delete();

        return response()->json([
            'message' => 'membership.removed'
        ], 200);
    }
}
