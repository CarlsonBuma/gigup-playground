<?php

use Illuminate\Support\Facades\Route;
use App\Http\Services\GoogleAuthController;

/**
 ** Laravel Socialite
 *  https://laravel.com/docs/12.x/socialite#introduction
 *  Routes: "/routes/web/services.php"
 *  Controllers: "/app/Http/Services"
 * 
 ** Service Setup:
 *  Routes: "/routes/web/services.php"
 *      1. Setup Google Cloud Environment 
 *          - https://console.cloud.google.com/
 *          - APIs & Sevices/Anmeldedaten: "OAuth 2.0-Client-IDs" set Redirect-URIs
 *      2. Define .env attributes "GOOGLE_*"
 *          - see Google Secrets
 *       
 ** Local Development: Laravel Herd Testing
 *  https://herd.laravel.com/docs/macos/advanced-usage/social-auth  
 *  
 */
Route::get('/google-auth/redirect', [GoogleAuthController::class, 'redirect'])
    ->middleware(['throttle:9,1']);
Route::get('/google-auth/callback', [GoogleAuthController::class, 'callback'])
    ->middleware(['throttle:9,1']);
