<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserAuthController extends Controller
{
    /**
     ** Public Accessible Route
     *  User Login 
     *  > Attemps-Middleware: throttle:6,1
     *  > Check Token: $email_verified_at
     *  > Start Session
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Email exists
        if($user = User::where('email', $request->email)->first()) {

            // Email verification
            if (is_null($user->email_verified_at)) {
                return response()->json([
                    'status' => 'email_not_verified',
                    'email' => $user->email,
                    'message' => 'Please verify your email before accessing your account.',
                ], 401);
            }

            // Password Check
            if (Hash::check($request->password, $user->password)) {
                
                // Sanctum SPA login
                Auth::login($user);
                $request->session()->regenerate();

                return response()->json([
                    'message' => 'Session created.',
                ], 200);
            }
        }

        return response()->json([
            'message' => 'The provided credentials do not match our records.',
        ], 422);
    }


    /**
     * Undocumented function
     *
     * @return void
     */
    public function logout(Request $request)
    {
        // Log out the user from the web guard
        Auth::guard('web')->logout();

        // Invalidate the session
        $request->session()->invalidate();

        // Regenerate CSRF token
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Session closed.'
        ], 200);
    }


    /**
     * Authenticate User via Token
     *
     * @param string $email
     * @param string $token
     * @param Request $request
     * @return void
     */
    // public function verifyToken(string $email, string $token, Request $request)
    // {
    //     if (
    //         $request->hasValidSignature() &&
    //         $user = User::where([
    //             'email' => $email,
    //             'token' => $token
    //         ])->first()
    //     ) {
    //         // Mark email as verified
    //         $user->email_verified_at = $user->email_verified_at ?? now();
    //         $user->token = null; // clear verification token
    //         $user->save();

    //         // Sanctum SPA login: use session guard
    //         Auth::login($user);
    //         $request->session()->regenerate();

    //         return response()->json([
    //             'message' => 'Email verified and session started.',
    //             'user' => $user,
    //         ], 200);
    //     }

    //     return response()->json([
    //         'message' => 'Link has expired.',
    //     ], 422);
    // }

}
