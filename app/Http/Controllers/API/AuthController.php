<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(Request $request)
    {
        $data = $this->authService->register($request->all());

        return response()->json($data)->cookie(
            'token',
            $data['token'],
            60*24*7,
            '/',
            'localhost',   // 🔥 must
            false,         // http
            true,          // httpOnly
            false,
            'Lax'          // 🔥 important
        );
    }

    public function login(LoginRequest $request)
    {
        //         Route → Controller → LoginRequest → AuthService → UserRepository → User(Model)
        //                                                      ↓
        //                                                token create
        // Controller → response()->json()->cookie(...)

        $data = $this->authService->login($request->validated());

        if (!$data['status']) {
            return response()->json($data, 401);
        }

        return response()
            ->json($data)
            ->cookie(
                'token',
                $data['token'],
                60 * 24 * 7, // 7 days
                '/',
                'localhost', // ⚠️ change in production
                false,       // https হলে true
                true,        // httpOnly
                false,
                'Lax'
            );
        
    }

    // ✅ Current user
    public function me(Request $request)
    {
        return response()->json(
            $this->authService->me($request->user())
        );
    }

    // ✅ Logout
    public function logout(Request $request)
    {
        $data = $this->authService->logout($request->user());

        return response()->json($data)
            ->cookie(
                'token',
                '',     // empty
                -1,     // 🔥 expire immediately
                '/',
                null,
                false,  // https হলে true
                true,   // httpOnly
                false,
                'Lax'
            );
    }
}