<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\UserAccountController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\UserDeleteController;
use App\Http\Controllers\Auth\UserEmailController;

//* Role: Guest
Route::middleware(['guest'])->group(function () {
    
    // Client Login
    Route::post('/login', [UserAuthController::class, 'login'])
        ->middleware(['throttle:9,1']);

    Route::post('/account/register', [UserAccountController::class, 'register'])
        ->middleware(['throttle:9,1']);

    // Verify Email
    Route::post('/account/email-verification-request', [EmailVerificationController::class, 'sendToken'])
        ->middleware(['throttle:3,1']);
    Route::put('/account/email-verification/{id}/{token}', [EmailVerificationController::class, 'verifyToken'])
        ->middleware(['throttle:6,1', 'has_signed_link'])
        ->name('email.verification');

    // Reset Password
    Route::post('/account/password-reset-request', [PasswordResetController::class, 'sendToken'])
        ->middleware(['throttle:3,1']);
    Route::put('/account/password-reset/{id}/{token}', [PasswordResetController::class, 'verifyToken'])
        ->middleware(['throttle:6,1', 'has_signed_link'])
        ->name('password.reset');
    
    // Transfer Account
    Route::put('/account/transfer/{id}/{token}/{email}', [UserEmailController::class, 'verifyEmailTransfer'])
        ->middleware(['throttle:6,1', 'has_signed_link'])
        ->name('transfer.account');
});

//* Role: User
Route::middleware(['auth:sanctum', 'email_is_verified'])->group(function () {

    //* Manage Profile Infos
    Route::post('/account/update-name', [UserAccountController::class, 'changeName']);
    Route::post('/account/update-avatar', [UserAccountController::class, 'changeAvatar']);
    Route::post('/account/reset-password', [UserAccountController::class, 'changePassword'])
        ->middleware(['throttle:9,1']);

    //* Manage Account
    Route::post('/account/invalidate-tokens', [UserAccountController::class, 'invalidateTokens']);
    Route::post('/account/invalidate-email', [UserAccountController::class, 'invalidateEmail']);
    Route::post('/account/transfer-email', [UserEmailController::class, 'initializeEmailTransfer']);

    //* Delete - Data Privacy!
    Route::post('/account/delete', [UserDeleteController::class, 'deleteAccount']);

    //* Logout
    Route::post('/logout', [UserAuthController::class, 'logout']);
});
