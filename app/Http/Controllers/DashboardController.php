<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user;

        return response()->json([
            'success' => true,
            'message' => 'Welcome to dashboard',
            'data' => [
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                ],
                'dashboard_content' => 'This is your protected dashboard area'
            ]
        ]);
    }
}