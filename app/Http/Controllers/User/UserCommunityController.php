<?php

namespace App\Http\Controllers\User;


use App\Http\Controllers\Controller;
use App\Models\Collections\UserCollection;
use App\Models\Collections\UserCommunityCollection;
use App\Models\UserCommunities;
use App\Models\UserCommunityMemberships;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserCommunityController extends Controller
{
    /**
     * Undocumented function
     *
     * @param Request $request
     * @param string $id
     * @return void
     */
    public function loadMemberships(Request $request, string $id)
    {
        $community = $request->attributes->get('community');

        $members = DB::table('user_community_memberships as m')
            ->join('users as u', 'u.id', '=', 'm.user_id')
            ->where('m.community_id', $community->id)
            ->whereNull('u.archived_at')
            ->select(
                'u.id as user_id',
                'u.name',
                'u.avatar',
                'u.email',
                'u.is_public',
                'u.archived_at',
                'm.community_id',
                'm.id as membership_id',
                'm.privacy_enabled',
                'm.created_at',
            )
            ->get()
            ->map(fn ($row) => [
                '_type' => 'Collection $membership',
                'id' => $row->membership_id,
                'community_id' => $row->community_id,
                'created_at' => $row->created_at,
                'user' => UserCollection::render_public_user(new \App\Models\User([
                        'id'    => $row->user_id,
                        'name'  => $row->name,
                        'avatar'=> $row->avatar,
                        'email' => $row->email,
                        'is_public' => $row->is_public,
                        'archived_at' => $row->archived_at,
                    ]), $row->privacy_enabled)
            ]);

        return response()->json([
            'members' => $members,
            'message' => 'community.members'
        ], 201);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @param string $id
     * @param string $memberID
     * @return void
     */
    public function removeMembership(Request $request, string $id, string $memberID)
    {
        $community = $request->attributes->get('community');

        $deleted = UserCommunityMemberships::where('id', $memberID)
            ->where('community_id', $community->id)
            ->delete();

        if (! $deleted) {
            return response()->json([
                'message' => 'membership.not_found'
            ], 404);
        }

        return response()->json([
            'message' => 'membership.removed'
        ], 200);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function index(Request $request)
    {
        $communities = UserCommunities::withCount('has_users')
            ->where('user_id', $request->user()->id)
            ->whereNull('archived_at')
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($community) {
                return UserCommunityCollection::render_user_community($community);
            })
            ->filter()   // remove nulls if transformer returns null
            ->values();


        return response()->json([
            'communities' => $communities,
            'message' => 'user.communitites'
        ], 200);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:99',
            'description' => 'nullable|string|max:999',
            'website'     => 'nullable|string|max:255',
        ]);

        $community = UserCommunities::create([
            'user_id'      => $request->user()->id,
            'name'         => $validated['name'],
            'description'  => $validated['description'] ?? null,
            'website'      => $validated['website'] ?? null,
            'access_token' => Str::uuid(),
        ]);

        return response()->json([
            'community' => UserCommunityCollection::render_user_community($community),
            'message' => 'user.community.created'
        ], 201);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @param string $id
     * @return void
     */
    public function update(Request $request, string $id)
    {
        $community = $request->attributes->get('community');

        $community->update($request->validate([
            'name'        => 'string|max:99',
            'description' => 'nullable|string|max:999',
            'website'     => 'nullable|string|max:255',
        ]));

        return response()->json([
            'community' => UserCommunityCollection::render_user_community($community),
            'message' => 'user.community.updated.'
        ], 201);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $id
     * @return void
     */
    public function publishCommunity(Request $request, $id)
    {
        $community = $request->attributes->get('community');
        $validated = $request->validate([ 
            'is_public' => 'boolean' 
        ]); 
        
        $community->update($validated);

        return response()->json([
            'message' => 'user.community.published.'
        ], 200);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $id
     * @return void
     */
    public function refreshToken(Request $request, $id)
    {
        $uuid = Str::uuid();
        $community = $request->attributes->get('community');
        $community->update(['access_token' => $uuid]);

        return response()->json([
            'token' => $uuid,
            'message' => 'user.community.token.refresh'
        ], 201);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $id
     * @return void
     */
    public function archive(Request $request, $id)
    {
        $community = $request->attributes->get('community');
        $community->update(['archived_at' => now()]);

        return response()->json([
            'community' => UserCommunityCollection::render_user_community($community),
            'message' => 'user.community.archived'
        ], 201);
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
        $community = $request->attributes->get('community');
        $community->delete();

        return response()->json([
            'message' => 'user.community.deleted.'
        ], 200);
    }
}
