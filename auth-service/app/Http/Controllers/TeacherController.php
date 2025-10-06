<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
   public function index()
{
    return response()->json([
        'message' => 'Welcome Teacher',
        'classes_today' => 5,
        'pending_reviews' => 12,
    ]);
}
}
