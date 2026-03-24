<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCommunities extends Model
{
    use HasFactory;

    protected $table = 'user_communities';

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'website',
        'access_token',
        'is_public',
        'archived_at',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'archived_at' => 'datetime',
    ];

    // Relationship
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function has_users()
    {
        return $this->belongsToMany(User::class, 'user_community_memberships', 'community_id', 'user_id')
            ->withPivot('privacy_enabled')
            ->withTimestamps();
    }
}
