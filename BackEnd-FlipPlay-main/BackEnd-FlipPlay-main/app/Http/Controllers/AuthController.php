<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\JWTGuard;

class AuthController extends Controller
{
    // 1. POST /api/auth/register
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role ?? 'user',
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'user'    => $user,
        ], 201);
    }

    // 2. POST /api/auth/login
    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        /** @var JWTGuard $guard */
        $guard = auth('api');
        $token = $guard->attempt($credentials);

        if (!$token) {
            return response()->json([
                'message' => 'Invalid email or password',
            ], 401);
        }

        return response()->json([
            'message' => 'Login successfully',
            'user'    => $guard->user(),
            'token'   => $token,
        ]);
    }

    // 3. GET /api/auth/me
    public function me()
    {
        return response()->json([
            'user' => auth('api')->user(),
        ], 200);
    }

    // 4. POST /api/auth/logout
    public function logout()
    {
        /** @var JWTGuard $guard */
        $guard = auth('api');
        $guard->logout();

        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }
}
