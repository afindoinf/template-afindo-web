<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Stevebauman\Purify\Facades\Purify;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'UserName' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ]);

        $credentials = [
            'UserName' => Purify::clean($request->input('UserName')),
            'password' => $request->input('password'),
        ];

        $user = User::where('UserName', $credentials['UserName'])->first();
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.',
            ], 401);
        }

        if (! Hash::check($credentials['password'], $user->Password, [])) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.',
            ], 401);
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logout successful',
        ], 200);
    }

    public function logoutAll(Request $request)
    {
        $user = $request->user();
        if ($user) {
            $user->tokens()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'All tokens revoked',
        ], 200);
    }
}
