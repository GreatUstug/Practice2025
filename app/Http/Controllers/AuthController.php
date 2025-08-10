<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Http\Requests\AuthRequest;
use App\Http\Requests\RegRequest;

class AuthController extends Controller
{

    protected $authService;
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function Login(AuthRequest $request)
    {
        $result = $this->authService->AuthUser($request->validated());
        return response()->json([
            'access_token' => $result['token'],
            'token_type' => 'Bearer',
            'user_id' => $result['user_id'],
        ], 200);
    }

    public function Reg(RegRequest $request)
    {
        $token = $this->authService->RegUser($request->validated());
        return response()->json(['message' => 'User create successfulle!',
                                       'access_token' => $token,
                                       'token_type' => 'Bearer'], 201);
    }
}