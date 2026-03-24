<?php

use App\Http\Controllers\User\CommunityMembershipController;
use App\Http\Controllers\User\UserAccessController;
use App\Http\Controllers\User\UserCommunityController;
use App\Http\Controllers\User\UserFormController;
use Illuminate\Support\Facades\Route;

// Authenticated User
Route::middleware(['auth:sanctum', 'email_is_verified'])->group(function () {

    //* Authorize User
    Route::get('/authorize', [UserAccessController::class, 'authorizeAccess']);

    //* Community Memberships
    Route::get('/memberships', [CommunityMembershipController::class, 'index']);
    Route::put('/membership/join/{token}', [CommunityMembershipController::class, 'join']);
    Route::put('/membership/{id}/set-privacy', [CommunityMembershipController::class, 'setPrivacy']);
    Route::delete('/membership/{id}', [CommunityMembershipController::class, 'delete']);

    
    //* Community Builder
    Route::get('/user/communities', [UserCommunityController::class, 'index']);
    Route::post('/user/community/create', [UserCommunityController::class, 'create']);

    // Community Management
    Route::middleware('community_owner')->group(function () {
        Route::put('/user/community/{id}', [UserCommunityController::class, 'update']);
        Route::delete('/user/community/{id}', [UserCommunityController::class, 'delete']);

        Route::get('/user/community/{id}/memberships', [UserCommunityController::class, 'loadMemberships']);
        Route::delete('/user/community/{id}/memberships/{memberID}', [UserCommunityController::class, 'removeMembership']);
    
        // Access
        Route::put('/user/community/{id}/publish', [UserCommunityController::class, 'publishCommunity']);
        Route::put('/user/community/{id}/token-refresh', [UserCommunityController::class, 'refreshToken']);
        Route::put('/user/community/{id}/archive', [UserCommunityController::class, 'archive']);
    });
    

    //* Formbuidler
    Route::get('/user/forms', [UserFormController::class, 'index']);
    Route::post('/user/form', [UserFormController::class, 'store']);
    Route::get('/user/forms/{id}', [UserFormController::class, 'show']);
    Route::put('/user/forms/{id}', [UserFormController::class, 'update']);
    Route::put('/user/forms/{id}/archive', [UserFormController::class, 'archive']);
    Route::delete('/user/forms/{id}', [UserFormController::class, 'destroy']);
});
