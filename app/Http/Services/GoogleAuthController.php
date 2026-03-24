<?php

namespace App\Http\Services;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect to Google
     *
     * @param Request $request
     * @return void
     */
    public function redirect(Request $request)
    {
        $redirect = $request->query('redirect', '');
        
        $request->session()->put('oauth_redirect', $redirect);

        return Socialite::driver('google')->redirect();
    }


    /**
     * Callback from Google
     * 
     * Note:
     * In case user has manually created its account, and afterwards Login with Google,
     * We are sure, the email already belongs to google account, by Socialite validation.
     * Therefore, only email matters instead of google_id
     *  > Email impersionation is not possible.
     *
     * @param Request $request
     * @return void
     */
    public function callback(Request $request)
    {
        // Redirect to Client
        $clientURL = config('app.client_url');

        try {

            // Retrieve redirect from session
            $redirect = $request->session()->pull('oauth_redirect', '');
            $redirectURL = $redirect
                ? $clientURL . '/login?redirect=' . urlencode($redirect)
                : $clientURL . '/login';
            
            // Safety check: email must exist
            $googleUser = Socialite::driver('google')->user();
            if (empty($googleUser->email || $googleUser->id)) {
                return redirect($redirectURL)->with('error', 'Google authentication failed: Email missing.');
            }

            // Google User
            if($existingUser = User::where('google_id', $googleUser->id)->first()) {
                $existingUser->update([
                    'google_avatar' => $googleUser->avatar,
                ]);

                // Authenticate & Redirect
                Auth::login($existingUser);
                $request->session()->regenerate();
                return redirect($redirectURL);
            }
            
            // Add New Account
            $existingUser = User::where('email', $googleUser->email)->first();
            if(!$existingUser) {
                $user = User::create([
                    'email' => $googleUser->email,
                    'name' => $googleUser->name,
                    'google_id' => $googleUser->id,
                    'google_avatar' => $googleUser->avatar,
                    'password' => Hash::make(Str::random(64)),
                    'email_verified_at' => now(),
                ]);

                // Authenticate & Redirect
                Auth::login($user);
                $request->session()->regenerate();
                return redirect($redirectURL);
            }

            // Connect google account with existing account
            // Email must not be verified -> possible Impersination
            if($existingUser && !$existingUser->email_verified_at) {
                $existingUser->update([
                    'password' => Hash::make(Str::random(64)),
                    'google_id' => $googleUser->id,
                    'google_avatar' => $googleUser->avatar,
                    'email_verified_at' => now(),
                ]);

                // Authenticate & Redirect
                Auth::login($existingUser);
                $request->session()->regenerate();
                return redirect($redirectURL);
            }

            // Account can not be linked to Google
            Log::channel('google')->info("GoogleAuthController: Existing account not linked to Google: {$existingUser->email}");
            return redirect($redirectURL)->with('error', 'Account not linked to a Google Account.');

        } catch (\Throwable $e) {
            Log::channel('google')->error('Google OAuth callback failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect($redirectURL)->with('error', 'Authentication failed. Please try again.');
        }
    }
}
