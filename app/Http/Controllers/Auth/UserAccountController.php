<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Classes\FileStorage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserAccountController extends Controller
{
    /**
     * Create new User Account
     *
     * @param Request $request
     * @return void
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:125'],
            'email' => ['required', 'string', 'email', 'unique:users', 'max:255'],
            'terms' => ['required', 'boolean'],
            'privacy' => ['required', 'boolean'],
        ]);

        // Process
        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' =>  Hash::make(Str::random(125))
        ]);
        
        return response()->json([
            'message' => 'Your account has been created.',
        ], 200);
    }

    /**
     * Change Avatar
     *  > Update Avatar
     *      > Delete Old Avatar
     *      > Add new Avatar
     *      > Link new Avatar with DB
     *  > Delete Avatar
     *      > Delete Old Avatar 
     *
     * @param Request $request
     * @return void
     */
    public function changeAvatar(Request $request) {
        
        $request->validate([
            'file' => ['nullable', 'mimes:jpg,jpeg,png', 'max:20480'],
        ]);

        $user = User::find(Auth::id());
        $imgSrc = FileStorage::storeFile(
            $request->file('file'),
            FileStorage::$userStore,
            $user->avatar,
            $user->id,
        );
        
        $user->avatar = $imgSrc;
        $user->google_avatar = null;
        $user->save();

        return response()->json([
            'message' => 'Avatar updated.',
        ], 200);
    }

    /**
     * Change Username
     *
     * @param Request $request
     * @return void
     */
    public function changeName(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:21'],
        ]);

        User::find(Auth::id())->update([
            'name' => $data['name'],
        ]);

        return response()->json([
            'message' => 'Username updated.',
        ], 200);
    }

    /**
     * Update Password
     * via Email Token Request.
     *
     * @param Request $request
     * @return void
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password'   => ['required'],
            'new_password'       => ['required', 'min:8'],
            'password_confirm'   => ['required', 'same:new_password'],
        ]);

        $user = $request->user();

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'Current password is incorrect.'
            ], 422);
        }

        // Update password
        $user->update([
            'password' => bcrypt($request->new_password)
        ]);

        return response()->json([
            'message' => 'Password updated successfully.'
        ]);
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function invalidateTokens(Request $request)
    {
        $user = $request->user();

        // Delete ALL tokens (logout everywhere)
        $user->tokens()->delete();

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'All sessions have been removed.'
        ]);
    }

    /**
     * Ref. GoogleAuthController
     * Add Google Login
     *
     * @return void
     */
    public function invalidateEmail(Request $request)
    {
        $user = $request->user();
        $user->update([
            'email_verified_at' => null,
            'google_id' => null,
            'google_avatar' => null,
        ]);

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'You are able to login with one of our providers.',
        ], 200); 
    }
}
