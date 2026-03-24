<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Http\Controllers\Controller;

class AdminDashboardController extends Controller
{
    /**
     * Undocumented function
     *
     * @return void
     */
    public function load()
    {
        return response()->json([
            'users' => User::all()->count()
        ], 200);
    }
}
