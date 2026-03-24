<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserTokens extends Model
{
    use HasFactory;
    protected $table = 'public.user_tokens';

    // Token Abilities
    public static string $abilityPasswordReset = 'password-reset';
    public static string $abilityEmailTransfer = 'email-transfer';
    public static string $abilityEmailVerification = 'email-verification';

    protected $fillable = [
        'user_id',
        'email',
        'token',
        'ability',
        'revoked_at',
        'expires_at',
    ];

    protected $casts = [
        'revoked_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * User
     *
     * @return BelongsTo
     */
    public function belongs_to_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Set new Access Token
     *
     * @param User $user
     * @param string|null $email
     * @param string $ability
     * @param integer $hours
     * @return string
     */
    public static function issue(User $user, ?string $email, string $ability, int $hours = 24): string
    {
        $plain = Str::random(32); // URL-safe, 32 chars

        static::create([
            'user_id'    => $user->id,
            'email'      => $email,
            'token'      => hash('sha256', $plain),
            'ability'   => $ability,
            'expires_at' => now()->addHours($hours),
        ]);

        return $plain;
    }

    /**
     * Find a token by its plain-text value.
     *
     * @param integer $userID
     * @param string $plain
     * @return self|null
     */
    public static function findByPlainText(int $userID, string $plain): ?self
    {
        return static::where([
            'user_id' => $userID,
            'token' => hash('sha256', $plain)
        ])->first();
    }

    /**
     * Check if token is expired.
     *
     * @return boolean
     */
    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    /**
     * Check if token is revoked
     *
     * @return boolean
     */
    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }

    /**
     * Undocumented function
     *
     * @param string|null $ability
     * @return boolean
     */
    public function isValid(?string $ability = null): bool
    {
        return !$this->isExpired() 
            && !$this->isRevoked()
            && $this->ability === $ability;
    }

    /**
     * Revoke the token.
     *
     * @return void
     */
    public function revoke(): void
    {
        $this->update([
            'revoked_at' => now(),
        ]);
    }

    /**
     * Scope: only valid tokens.
     *
     * @param Builder $query
     * @return void
     */
    public function scopeValid(Builder $query)
    {
        return $query->whereNull('revoked_at')
                     ->where(function ($q) {
                         $q->whereNull('expires_at')
                           ->orWhere('expires_at', '>', now());
                     });
    }
}
