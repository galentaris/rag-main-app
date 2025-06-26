<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\AuthService;
use App\Http\Resources\UserResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function register(Request $request): Response
    {
        $validatedData = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string',
            'role_id'  => 'required|integer|exists:roles,id',
        ]);

        $result = $this->authService->register($validatedData);
        
        return response()->json([
            'message' => 'User registered successfully',
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
            'token_type' => 'Bearer'
        ], 201);
    }

    public function login(Request $request): Response
    {
        $validatedData = $request->validate([
            'email'    => 'required|string|email|max:255|exists:users',
            'password' => 'required|string',
        ]);

        try {
            $result = $this->authService->login($validatedData);
            
            return response()->json([
                'message' => 'User login successfully',
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
                'token_type' => 'Bearer'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 401);
        }
    }

    public function logout(Request $request): Response
    {
        $this->authService->logout($request->user()->currentAccessToken());

        return response()->json([
            'message' => 'User logged out successfully'
        ], 200);
    }
}
