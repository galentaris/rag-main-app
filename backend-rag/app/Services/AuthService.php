<?php

namespace App\Services;

use App\DTO\Request\Auth\RegisterUserDTO;
use App\DTO\Request\Auth\LoginUserDTO;
use App\DTO\Response\Auth\AuthResponseDTO;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AuthService
{
    /**
     * Menangani logika registrasi dan mengembalikan DTO respons.
     */
    public function register(array $validatedData): AuthResponseDTO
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

        return new AuthResponseDTO(
            message: 'User registered successfully',
            user: $user,
            token: $token,
            token_type: 'Bearer'
        );
    }

    /**
     * Menangani logika login dan mengembalikan DTO respons.
     */
    public function login(array $validatedData): AuthResponseDTO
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

        return new AuthResponseDTO(
            message: 'User login successfully',
            user: $user->load('role'),
            token: $token,
            token_type: 'Bearer'
        );
    }

    /**
     * Menangani logika logout dan mengembalikan DTO respons.
     */
    public function logout($currentToken): AuthResponseDTO
    {
        $currentToken->delete();
        
        return new AuthResponseDTO(
            message: 'User logged out successfully'
        );
    }
}