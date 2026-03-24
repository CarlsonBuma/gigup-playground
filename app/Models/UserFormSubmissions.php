<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class UserFormSubmissions extends Model
{
    protected $table = 'user_form_submissions';

    protected $fillable = [
        'form_id',
        'user_id',
        'submission_json',
        'submitted_at',
        'is_public',
        'archived_at',
    ];

    protected $casts = [
        'submission_json' => 'array',
        'submitted_at' => 'datetime',
        'is_public' => 'boolean',
        'archived_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function form()
    {
        return $this->belongsTo(UserForms::class, 'form_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    // Only submissions for a specific form
    public function scopeForForm(Builder $query, $formId)
    {
        return $query->where('form_id', $formId);
    }

    // Only submissions by a specific user
    public function scopeByUser(Builder $query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Only public submissions
    public function scopePublic(Builder $query)
    {
        return $query->where('is_public', true);
    }

    // Only active (not archived)
    public function scopeActive(Builder $query)
    {
        return $query->whereNull('archived_at');
    }

    // Search inside JSON (PostgreSQL JSONB)
    public function scopeWhereField(Builder $query, $fieldKey, $value)
    {
        return $query->where("submission_json->>$fieldKey", $value);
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
