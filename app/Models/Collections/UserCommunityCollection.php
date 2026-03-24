<?php

namespace App\Models\Collections;

use App\Models\UserCommunities;

abstract class UserCommunityCollection
{
    /**
     * Undocumented function
     *
     * @param UserCommunities $community
     * @return array|null
     */
    static public function render_public_community(UserCommunities $community): ?array
    {
        // Flag Archive
        $publicAccessible = $community->is_public;
        if(isset($community->archived_at)) 
            return null;
        
        return [
            'id'            => $community->id,
            'name'          => $community->name,
            'description'   => $community->description,
            'website'       => $community->website,
            'access_token' => $publicAccessible ? $community->access_token : null,
            'is_public'     => $publicAccessible,
            'members' => $community->has_users_count ?? $community->has_users()->count(),
        ];
    }

    /**
     * Undocumented function
     *
     * @param UserCommunities $community
     * @return array|null
     */
    static public function render_user_community(UserCommunities $community): ?array
    {
        // Flag Archive
        if(isset($community->archived_at)) 
            return null;

        return [
            'id'           => $community->id,
            'name'         => $community->name,
            'description'  => $community->description,
            'website'      => $community->website,
            'access_token' => $community->access_token,
            'is_public' => $community->is_public,
            'archived_at'  => $community->archived_at,
            'members' => $community->has_users_count ?? $community->has_users()->count(),
        ];
    }
}