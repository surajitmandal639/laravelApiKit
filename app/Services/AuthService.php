<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    protected $userRepo;

    public function __construct(UserRepository $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    public function register($data)
    {
        $data['password'] = Hash::make($data['password']);

        $user = $this->userRepo->create($data);

        $token = $user->createToken('login-token')->plainTextToken;

        return compact('user', 'token');
    }

    public function login($data)
    {
        $user = $this->userRepo->findByEmail($data['email']);

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw new \Illuminate\Http\Exceptions\HttpResponseException(
                response()->json([
                    'status' => false,
                    'message' => 'Invalid credentials'
                ], 401)
            );
        }

        $token = $user->createToken('login-token')->plainTextToken;

        return [
            'status' => true,
            'user' => $user,
            'token' => $token
        ];
    }

    public function me($user)
    {
        return [
            'status' => true,
            'user' => $user->only(['id','name','email'])
        ];
    }

    // ✅ Logout (current device)
    public function logout($user)
    {
        $user->currentAccessToken()?->delete();

        return [
            'status' => true,
            'message' => 'Logged out successfully'
        ];
    }

    // ✅ Logout (all device)
    public function logoutAll($user)
    {
        $user->tokens()->delete();

        return [
            'status' => true,
            'message' => 'Logged out from all devices'
        ];
    }
}