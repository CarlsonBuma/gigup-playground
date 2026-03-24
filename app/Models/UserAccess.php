<?php

namespace App\Models;

use App\Enums\AccessTokens;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserAccess extends Model
{
    use HasFactory;

    /**
     ** App Access Tokens
     *  Manage User Access via access-tokens and limits
     *      > "access-admin": Access Level 0
     *      > ...custom-tokens
     *
     */
    public static string $accessTokenAdmin = 'access-admin';

    // Database
    protected $table = 'public.user_access';
    protected $fillable = [
        'user_id',
        'is_active',
        'access_token',
        'quantity',
        'storage_limit_gb',
        'expiration_date',
        'status',
        'message',
    ];

    protected $casts = [
        'expiration_date' => 'datetime:Y-m-d H:i:s',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship: belongs to User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Undocumented function
     *
     * @param integer $userId
     * @param string $accessToken
     * @return UserAccess|null
     */
    public static function getValidUserAccessToken(int $userId, string $accessToken): ?UserAccess
    {
        if(! AccessTokens::fromToken($accessToken)) return null;
        return self::query()
            ->where('user_id', $userId)
            ->where('is_active', true)
            ->where('access_token', $accessToken)
            ->where('quantity', '>', 0)
            ->where(function ($q) {
                $q->whereNull('expiration_date')          // no expiration → always valid
                ->orWhere('expiration_date', '>', now()); // not expired
            })
            ->orderByDesc('expiration_date')
            ->first();
    }


    /**
     * Get all active access tokens for a user.
     * Returns the latest entry per access_token.
     *
     * @param integer $userId
     * @return Collection
     */
    public static function getValidUserAccessTokens(int $userId): ?Collection
    {
        $tokens = self::query()
            ->where('user_id', $userId)
            ->where('is_active', true)
            ->where('quantity', '>', 0)
            ->where(function ($q) {
                $q->whereNull('expiration_date')
                ->orWhere('expiration_date', '>', now());
            })
            ->orderBy('access_token')
            ->orderByDesc('expiration_date')
            ->distinct('access_token')
            ->get();

        return $tokens->filter(function ($item) {
            return AccessTokens::fromToken($item->access_token);
        })->values();
    }


    /**
     * Create or update a user access token.
     *
     * @param integer $userId
     * @param string $accessToken
     * @param integer|null $quantity
     * @param integer|null $storageLimitGB
     * @param string|null $expirationDate
     * @param string|null $message
     * @return self
     */
    public static function grantAccess(
        int $userId,
        string $accessToken = 'access-user',
        ?int $quantity = 1,
        ?int $storageLimitGB = 1,
        ?string $expirationDate = null,
        ?string $message = null,
        ?string $status = null
    ): self {
        return self::updateOrCreate(
            [
                'user_id' => $userId,
                'access_token' => $accessToken,
            ],
            [
                'quantity'          => $quantity,
                'storage_limit_gb'  => $storageLimitGB,
                'expiration_date'   => $expirationDate,
                'is_active'         => true,
                'status'            => $status,
                'message'           => $message,
            ]
        );
    }
}

