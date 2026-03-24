<?php

namespace App\Models;

use App\Models\UserFormSubmissions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UserForms extends Model
{
    protected $table = 'user_forms';

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'schema_json',
        'is_public',
        'archived_at',
    ];

    protected $casts = [
        'schema_json' => 'array',
        'is_public' => 'boolean',
        'archived_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function submissions()
    {
        return $this->hasMany(UserFormSubmissions::class, 'form_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    // Only forms owned by a specific user
    public function scopeOwnedBy(Builder $query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Only public forms
    public function scopePublic(Builder $query)
    {
        return $query->where('is_public', true);
    }

    // Only active (not archived)
    public function scopeActive(Builder $query)
    {
        return $query->whereNull('archived_at');
    }

    // Search by name
    public function scopeSearch(Builder $query, $term)
    {
        return $query->where('name', 'ILIKE', "%{$term}%");
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function archive()
    {
        $this->update(['archived_at' => now()]);
    }

    public function unarchive()
    {
        $this->update(['archived_at' => null]);
    }
}
