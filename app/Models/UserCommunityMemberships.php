<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

// Participations
class UserCommunityMemberships extends Pivot
{
    protected $table = 'user_community_memberships';

    protected $fillable = [
        'user_id',
        'community_id',
        'privacy_enabled',
    ];

    // Relationship
    public function community()
    {
        return $this->belongsTo(\App\Models\UserCommunities::class, 'community_id');
    }

    // Relationship
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
