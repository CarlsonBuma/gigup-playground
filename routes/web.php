<?php

use Illuminate\Support\Facades\Route;


// Backend: Initial Laravel Site
Route::get('/', function () { 
    return view('welcome'); 
});

// Client: Web Routes
// Watch out "config/cors.php"
require __DIR__.'/web/auth.php';
require __DIR__.'/web/admin.php';
require __DIR__.'/web/services.php';
