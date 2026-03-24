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

class UserEmailController extends Controller
{
    /**
     * Initialize Account transfer to new email
     * via E-Mail Verification Link
     *
     * @param Request $request
     * @return void
     */
    public function initializeEmailTransfer(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'string', 'email', 'unique:users', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        // Validate password
        $user = $request->user();
        if (!Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Ups, the given password is incorrect.'
            ], 422);
        }

        try {

            // Issue custom token (24h)
            DB::beginTransaction();
            $plainToken = UserTokens::issue(
                user: $user,
                email: null,
                ability: UserTokens::$abilityEmailTransfer,
                hours: 24
            );

            // Build verification link
            $verificationLink = Modulate::signedLink('transfer.account', [
                'id'    => $user->id,
                'token' => $plainToken,
                'email' => $data['email']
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

        // Log out the user from the web guard
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return response()->json([
            'message'  => 'Verification link sent to provided email.',
        ], 200);
    }


    /**
     ** Public Accessible Route
     * Verify Account transfer to new E-Mail
     *
     * @param string $id
     * @param string $token
     * @param string $email
     * @param Request $request
     * @return void
     */
    public function verifyEmailTransfer(string $id, string $token, string $email, Request $request)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'max:255', 'confirmed', Password::defaults()],
            'terms'    => ['required', 'boolean'],
            'privacy'  => ['required', 'boolean']
        ]);

        try {
            // Legal acceptance
            if (!$data['terms'] || !$data['privacy']) {
                throw new Exception('Please accept our terms-of-use.');
            }

            // Validate token
            $tokenRecord = UserTokens::findByPlainText($id, $token);
            if (!$tokenRecord || !$tokenRecord->isValid($tokenRecord::$abilityEmailTransfer)) {
                throw new Exception('Invalid or expired token.');
            }

            // Ensure new email is unique
            if (User::where('email', $email)->exists()) {
                throw new Exception('This email is already in use. Please log in with your previous credentials.');
            }

            // Update user
            $user = $tokenRecord->belongs_to_user;
            $user->email = $email;
            $user->password = Hash::make($data['password']);
            $user->email_verified_at = now();
            $user->google_id = null;
            $user->google_avatar = null;
            $user->save();

            // Revoke token
            // TODO: Revoke all tokens with this ability.
            $tokenRecord->revoke();

            // Delete ALL tokens (logout everywhere)
            // $user->tokens()->delete();
            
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
    }
}
