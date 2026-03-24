<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\AppController;

// Public Accessible Routes
Route::get('/app/get-newsfeed', [AppController::class, 'loadNewsfeed']);
Route::get('/app/get-languages', [AppController::class, 'loadLanguages']);
Route::get('/app/get-countries', [AppController::class, 'loadCountries']);
Route::get('/app/get-currencies', [AppController::class, 'loadCurrencies']);
