<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'public.users';
    protected $fillable = [
        
        // Account
        'name',
        'avatar',
        'email',
        'password',
        
        // Flags
        'is_public',
        'email_verified_at',
        'archived_at',

        // Access
        'token',
        'google_id',
        'google_avatar',
    ];

    protected $hidden = [
        'password',
        'token',
        'google_id'
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
            'archived' => 'datetime',
        ];
    }

    /**
     * User access records that are active, available, and not expired.
     */
    public function has_access_tokens(): HasMany
    {
        return $this->hasMany(UserAccess::class, 'user_id');
    }
}
