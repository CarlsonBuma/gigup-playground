<?php

namespace App\Http\Controllers\Auth;

use Exception;
use App\Models\User;
use App\Models\UserTokens;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Classes\Modulate;
use App\Mail\SendPasswordReset;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;


class PasswordResetController extends Controller
{
    /**
     ** Public Accessbile Route
     *  Send Reset Email
     *      > Generate URL, with Token 
     *      > Send verification link to new email
     *
     * @param Request $request
     * @return void
     */
    public function sendToken(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $user = User::where('email', $data['email'])->first();
        if ($user && $user->email_verified_at) {
            
            try {
                // Create Link
                // Issue custom token (24h)
                DB::beginTransaction();
                $plainToken = UserTokens::issue(
                    user: $user,
                    email: null,
                    ability: UserTokens::$abilityPasswordReset,
                    hours: 24
                );
                
                // Build verification link
                $verificationLink = Modulate::signedLink('password.reset', [
                    'id'    => $user->id,
                    'token' => $plainToken,
                ]);

                // Send email
                Mail::to($data['email'])->send(
                    new SendPasswordReset($verificationLink, $user)
                );

                DB::commit();
            } catch (Exception $e) {
                DB::rollBack();
                return response()->json([
                    'message' => $e->getMessage(),
                ], 422);
            }
        }

        return response()->json([
            'message' => 'Token has been sent to your email.',
        ], 200);
    }

    /**
     ** Public Accessbile Route
     *  Create new user passwort
     *      > Validate URL & Token
     *      > Update current password (hashed)
     *      > Login
     *
     * @param Request $request
     * @return void
     */
    public function verifyToken(String $id, String $token, Request $request) 
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'max:255', 'confirmed', Password::defaults()],
        ]);

        try {
            // Validate token
            $tokenRecord = UserTokens::findByPlainText($id, $token);
            if (!$tokenRecord || !$tokenRecord->isValid($tokenRecord::$abilityPasswordReset)) {
                throw new Exception('Invalid or expired token.');
            }

            // Update user
            $user = $tokenRecord->belongs_to_user;
            $user->password = Hash::make($data['password']);
            $user->save();

            // Revoke token
            $tokenRecord->revoke();
            Auth::login($user);
            $request->session()->regenerate();

            return response()->json([
                'message' => 'Session created.',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 401);
        }

        return response()->json([
            'message' => 'Link has been expired.',
        ], 422);
    }
}
