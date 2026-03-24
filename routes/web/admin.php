<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAccessController;
use App\Http\Controllers\Admin\AdminNewsfeedController;
use App\Http\Controllers\Admin\AdminDashboardController;


Route::middleware(['auth:sanctum', 'email_is_verified', 'access_admin'])->group(function () {
    
    //* Dashboard
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'load']);

    //* User Access Management
    Route::get('/admin/get-user-access', [AdminAccessController::class, 'loadUserAccess']);
    Route::post('/admin/create-user-access', [AdminAccessController::class, 'createUserAccess']);
    Route::post('/admin/update-user-access', [AdminAccessController::class, 'updateUserAccess']);

    //* Newsfeed Management
    Route::get('/admin/get-newsfeed/all', [AdminNewsfeedController::class, 'loadEntries']);
    Route::post('/admin/create-newsfeed', [AdminNewsfeedController::class, 'create']);
    Route::post('/admin/update-newsfeed', [AdminNewsfeedController::class, 'update']);
    Route::delete('/admin/delete-newsfeed/{id}', [AdminNewsfeedController::class, 'delete']);
});
