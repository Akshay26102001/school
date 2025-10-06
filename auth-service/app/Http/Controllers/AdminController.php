<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
{
    return response()->json([
        'message' => 'Welcome Admin',
        'stats' => [
            'total_users' => User::count(),
            'active_sessions' => 42,
        ]
    ]);
}
}
