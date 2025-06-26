<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\AuthService;
use App\DTO\Response\Auth\AuthResponseDTO;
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

        $responseDTO = $this->authService->register($validatedData);

        return response()->json($responseDTO->toArray(), 201);
    }

    public function login(Request $request): Response
    {
        $validatedData = $request->validate([
            'email'    => 'required|string|email|max:255|exists:users',
            'password' => 'required|string',
        ]);

        try {
            // 1. Validasi -> 2. Panggil Service -> 3. Kembalikan Response
            $responseDTO = $this->authService->login($validatedData);
            return response()->json($responseDTO->toArray(), 200);

        } catch (ModelNotFoundException $e) {
            // Tangkap exception dan buat respons error
            $errorResponse = new AuthResponseDTO(message: $e->getMessage());
            return response()->json($errorResponse->toArray(), 401);
        }
    }

    public function logout(Request $request): Response
    {
        $responseDTO = $this->authService->logout($request->user()->currentAccessToken());

        return response()->json($responseDTO->toArray(), 200);
    }
}
