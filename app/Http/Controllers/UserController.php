<?php

namespace App\Http\Controllers;

class UserController extends Controller
{
    private $usersFile = 'storage/users.json';

    public function getAllUsers()
    {
        $users = $this->readJsonFile($this->usersFile);

        $users = array_map(function ($user) {
            unset($user['password']);
            return $user;
        }, $users);

        return response()->json([
            'success' => true,
            'message' => 'Users retrieved successfully',
            'data' => $users,
            'total' => count($users)
        ]);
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