<?php

namespace App\Models\Collections;

use App\Http\Classes\FileStorage;
use App\Models\User;
use App\Models\UserAccess;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

abstract class UserCollection
{
    /**
     * Render user and its access
     *
     * @param User $user
     * @return array
     */
    static public function render_user(User $user): array
    {
        return [
            '_type' => 'Collection $user',
            'id' => $user->id,
            'name' => $user->name,
            'avatar' => self::render_avatar_src($user),
            'email' => $user->email,
        ];
    }

    /**
     * Undocumented function
     *
     * @param User $user
     * @param boolean|null $isPrivate
     * @return array
     */
    static public function render_public_user(User $user, ?bool $isPrivate = false): array
    {
        return [
            '_type' => 'Collection $user',
            'id' => $user->id,
            'name' => $isPrivate ? 'Set to private.' : $user->name,
            'avatar' => $isPrivate ? null : self::render_avatar_src($user),
            'email' => $isPrivate ? null : $user->email,
        ];
    }

    /**
     ** Render access tokens
     *  Defines what app features, user can access within UI
     *
     * @param UserAccess|null $user
     * @return array
     */
    static public function render_user_access(?UserAccess $access): array
    {
        if(!$access?->access_token) return [];
        return [
            '_type' => 'Collection $accessToken',
            'id' => $access->id,
            'access_token' => $access->access_token,
            'quantity' => $access->quantity,
            'storage_limit_gb' => (float) $access->storage_limit_gb,
            'expiration_date' => $access->expiration_date,
            'is_active' => $access->is_active,
            'status' => $access->status,
            'updated_at' => $access->updated_at
        ];
    }

    /**
     * Undocumented function
     *
     * @param User $user
     * @return string
     */
    static private function render_avatar_src(User $user): string
    {
        return $user->avatar
            ? URL::to(Storage::url(FileStorage::$userStore)) . '/' . $user->avatar
            : $user->google_avatar ?? '';
    }
}