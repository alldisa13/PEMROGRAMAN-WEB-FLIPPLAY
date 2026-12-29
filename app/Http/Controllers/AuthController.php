<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;

class AuthController extends Controller
{
    // POST /api/auth/register (public)
    public function register(RegisterRequest $request)
    {
        // Hanya name, email, password. Role tidak dibaca dari request,
        // sehingga selalu memakai default 'user' dari database.
        $user = User::create($request->only('name', 'email', 'password'))->refresh();

        return response()->json([
            'message' => 'User registered successfully',
            'user'    => new UserResource($user),
        ], 201);
    }

    // POST /api/auth/login (public)
    public function login(LoginRequest $request)
    {
        $token = auth('api')->attempt($request->only('email', 'password'));

        if (! $token) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        return response()->json([
            'message'    => 'Login successfully',
            'user'       => new UserResource(auth('api')->user()),
            'token'      => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60, // detik
        ]);
    }

    // GET /api/auth/me (protected)
    public function me()
    {
        return response()->json([
            'user' => new UserResource(auth('api')->user()),
        ], 200);
    }

    // POST /api/auth/logout (protected)
    public function logout()
    {
        // Token dimasukkan ke blacklist, sehingga tidak bisa dipakai lagi
        auth('api')->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }
}
