<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private $usersFile = 'storage/users.json';
    private $sessionsFile = 'storage/sessions.json';

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6',
        ]);

        $users = $this->readJsonFile($this->usersFile);

        foreach ($users as $user) {
            if ($user['email'] === $request->email) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email already registered'
                ], 400);
            }
        }

        $newUser = [
            'id' => count($users) + 1,
            'name' => $request->name,
            'email' => $request->email,
            'password' => password_hash($request->password, PASSWORD_DEFAULT),
            'created_at' => now()->toDateTimeString(),
        ];

        $users[] = $newUser;
        $this->writeJsonFile($this->usersFile, $users);

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'data' => [
                'id' => $newUser['id'],
                'name' => $newUser['name'],
                'email' => $newUser['email'],
                'created_at' => $newUser['created_at'],
            ]
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $users = $this->readJsonFile($this->usersFile);

        $user = null;
        foreach ($users as $u) {
            if ($u['email'] === $request->email) {
                $user = $u;
                break;
            }
        }

        if (!$user || !password_verify($request->password, $user['password'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        $sessionToken = Str::random(60);

        $sessions = $this->readJsonFile($this->sessionsFile);
        $sessions[] = [
            'token' => $sessionToken,
            'user_id' => $user['id'],
            'created_at' => now()->toDateTimeString(),
            'expires_at' => now()->addHours(24)->toDateTimeString(),
        ];
        $this->writeJsonFile($this->sessionsFile, $sessions);

        $cookie = cookie('session_token', $sessionToken, 60 * 24);

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
            ]
        ])->cookie($cookie);
    }

    public function logout(Request $request)
    {
        $sessionToken = $request->cookie('session_token');

        if ($sessionToken) {
            $sessions = $this->readJsonFile($this->sessionsFile);
            $sessions = array_filter($sessions, function ($session) use ($sessionToken) {
                return $session['token'] !== $sessionToken;
            });
            $this->writeJsonFile($this->sessionsFile, array_values($sessions));
        }

        $cookie = cookie()->forget('session_token');

        return response()->json([
            'success' => true,
            'message' => 'Logout successful'
        ])->cookie($cookie);
    }

    private function readJsonFile($filePath)
    {
        if (!file_exists($filePath)) {
            return [];
        }
        $content = file_get_contents($filePath);
        return json_decode($content, true) ?: [];
    }

    private function writeJsonFile($filePath, $data)
    {
        $dir = dirname($filePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT));
    }
}