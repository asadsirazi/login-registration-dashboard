<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthenticateCookie
{
    private $usersFile = 'storage/users.json';
    private $sessionsFile = 'storage/sessions.json';

    public function handle(Request $request, Closure $next)
    {
        $sessionToken = $request->cookie('session_token');

        if (!$sessionToken) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Please login first.'
            ], 401);
        }

        $sessions = $this->readJsonFile($this->sessionsFile);

        $session = null;
        foreach ($sessions as $s) {
            if ($s['token'] === $sessionToken) {
                $session = $s;
                break;
            }
        }

        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid session. Please login again.'
            ], 401);
        }

        if (strtotime($session['expires_at']) < time()) {
            return response()->json([
                'success' => false,
                'message' => 'Session expired. Please login again.'
            ], 401);
        }

        $users = $this->readJsonFile($this->usersFile);
        $user = null;
        foreach ($users as $u) {
            if ($u['id'] === $session['user_id']) {
                $user = $u;
                break;
            }
        }

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.'
            ], 401);
        }

        $request->merge(['user' => $user]);

        return $next($request);
    }

    private function readJsonFile($filePath)
    {
        if (!file_exists($filePath)) {
            return [];
        }
        $content = file_get_contents($filePath);
        return json_decode($content, true) ?: [];
    }
}