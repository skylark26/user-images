<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;

class AuthService
{
    public function register(array $data): bool|User
    {
        try {
            $user = User::create($data);
            $user->createToken('auth_token');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return false;
        }
        return $user;
    }

    public function issueToken(User $user): string
    {
        return $user->createToken('auth_token')->plainTextToken;
    }

    public function login(array $data): bool|User
    {
        $user = User::where('email', Arr::get($data, 'email'))->first();
        if (!$user || !Hash::check(Arr::get($data, 'password'), $user->password)) {
            return false;
        }

        return $user;
    }
}
