<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginAuthRequest;
use App\Http\Requests\RegisterAuthRequest;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService)
    {

    }

    public function register(RegisterAuthRequest $request)
    {
        $data = $request->validated();
        $user = $this->authService->register($data);
        if (!$user) {
            return response()->json(['message' => 'Failed to create a user'], 500);
        }
        $token = $this->authService->issueToken($user);

        return response()->json(['user' => $user, 'token' => $token], 201);
    }

    public function login(LoginAuthRequest $request)
    {
        $data = $request->validated();
        $user = $this->authService->login($data);
        if (!$user) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }
        $token = $this->authService->issueToken($user);

        return response()->json(['user' => $user, 'token' => $token]);
    }
}
