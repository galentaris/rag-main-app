<?php

namespace App\Services;

use App\DTO\Request\Auth\RegisterUserDTO;
use App\DTO\Request\Auth\LoginUserDTO;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AuthService
{
    /**
     * Menangani logika registrasi dan mengembalikan user dan token.
     */
    public function register(array $validatedData): array
    {
        $dto = new RegisterUserDTO(
            $validatedData['name'],
            $validatedData['email'],
            $validatedData['password'],
            $validatedData['role_id'],
        );

        $user = User::create([
            'name'     => $dto->name,
            'email'    => $dto->email,
            'password' => Hash::make($dto->password),
            'role_id'  => $dto->roleId,
        ]);

        $token = $user->createToken($dto->email)->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * Menangani logika login dan mengembalikan user dan token.
     */
    public function login(array $validatedData): array
    {
        $dto = new LoginUserDTO(
            $validatedData['email'],
            $validatedData['password']
        );

        $user = User::where('email', $dto->email)->first();

        if (!$user || !Hash::check($dto->password, $user->password)) {
            throw new ModelNotFoundException('Invalid Password or Email');
        }

        $user->tokens()->delete();
        $token = $user->createToken($dto->email)->plainTextToken;
        
        // Load role relationship
        $user->load('role');

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * Menangani logika logout.
     */
    public function logout($currentToken): void
    {
        $currentToken->delete();
    }
}