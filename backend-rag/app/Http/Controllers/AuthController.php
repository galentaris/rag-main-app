<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\AuthService;
use App\DTO\Auth\RegisterUserDTO;
use App\DTO\Auth\LoginUserDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function register (Request $request): Response {
       $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string',
            'role_id'  => 'required|integer|exists:roles,id',
        ]);

        $dto = new RegisterUserDto(
            $data['name'],
            $data['email'],
            $data['password'],
            $data['role_id'],
        );

        ['user' => $user, 'token' => $token] = $this->authService->register($dto);

        return response()->json([
            'message'    => 'User registered successfully',
            'user'       => $user,
            'token'      => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    public function login (Request $request): Response {
        $data = $request->validate([
            'email'    => 'required|string|email|max:255|exists:users',
            'password' => 'required|string',
        ]);

        $dto = new LoginUserDto($data['email'], $data['password']);

        try {
            ['user' => $user, 'token' => $token] = $this->authService->login($dto);

            return response()->json([
                'message'    => 'User logged in successfully',
                'user'       => $user,
                'token'      => $token,
                'token_type' => 'Bearer',
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 401);
        }
    }

    public function logout (Request $request): Response {
        $this->authService->logout($request->user()->currentAccessToken());

        return response()->json([
            'message' => 'User logged out successfully',
        ], 200);
    }
}
