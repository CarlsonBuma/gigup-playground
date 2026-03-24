<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Classes\FileStorage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserDeleteController extends Controller
{
    /**
     * Delete User Account
     *  > Remove Avatar
     *  > Logout User
     *
     * @param Request $request
     * @return void
     */
    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'max:255'],
        ]);

        $user = $request->user();

        if (! $user) {
            return response()->json([
                'message' => 'User not authenticated.',
            ], 401);
        }

        if (! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'The given password is incorrect.',
            ], 422);
        }

        // Remove avatar file if exists
        if ($user->avatar) {
            FileStorage::removeFile(
                FileStorage::$userStore,
                $user->avatar
            );
        }

        // Delete ALL tokens (logout everywhere)
        $user->tokens()->delete();
        $user->delete();

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Account deleted.',
        ], 200);
    }
}
