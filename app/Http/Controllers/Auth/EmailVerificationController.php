<?php

namespace App\Http\Controllers\Auth;

use Exception;
use App\Models\User;
use App\Models\UserTokens;
use Illuminate\Http\Request;
use App\Http\Classes\Modulate;
use Illuminate\Support\Facades\DB;
use App\Mail\SendEmailVerification;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class EmailVerificationController extends Controller
{
    /**
     ** Public Accessbile Route
     *  Request email verificaton
     *      > Generate URL, with Token 
     *      > Send verification link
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
        if ($user && !$user->email_verified_at) {
            
            try {
                // Create Link
                // Issue custom token (24h)
                DB::beginTransaction();
                $plainToken = UserTokens::issue(
                    user: $user,
                    email: null,
                    ability: UserTokens::$abilityEmailVerification,
                    hours: 24
                );
                
                // Build verification link
                $verificationLink = Modulate::signedLink('email.verification', [
                    'id'    => $user->id,
                    'token' => $plainToken,
                ]);

                // Send email
                Mail::to($data['email'])->send(
                    new SendEmailVerification($verificationLink, $user)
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
     *  Verify e-mail token
     *      > Validate URL & Token
     *      > Check if transfer-email is unique
     *      > Change email & update email_verified_at
     *      > Login
     *
     * @param String $id
     * @param String $hash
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
            if (!$tokenRecord || !$tokenRecord->isValid($tokenRecord::$abilityEmailVerification)) {
                throw new Exception('Invalid or expired token.');
            }

            // Update user
            $user = $tokenRecord->belongs_to_user;
            $user->password = Hash::make($data['password']);
            $user->email_verified_at = now();
            $user->save();

            // Revoke token
            $tokenRecord->revoke();

            // Sanctum SPA login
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
