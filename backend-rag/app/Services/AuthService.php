<?php

namespace App\Services;

use App\DTO\Auth\RegisterUserDTO;
use App\DTO\Auth\LoginUserDTO;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AuthService
{
    public function register(RegisterUserDTO $dto): array
    {
        $user = User::create([
            'name'     => $dto->name,
            'email'    => $dto->email,
            'password' => Hash::make($dto->password),
            'role_id'  => $dto->roleId,
        ]);

        $token = $user->createToken($dto->email)->plainTextToken;

        return ['user' => $user, 'token' => $token];
    }

    public function login(LoginUserDto $dto): array
    {
        $user = User::where('email', $dto->email)->first();

        if (! $user || ! Hash::check($dto->password, $user->password)) {
            throw new ModelNotFoundException('Invalid Password or Email');
        }

        $user->tokens()->delete();
        $token = $user->createToken($dto->email)->plainTextToken;

        return ['user' => $user->load('role'), 'token' => $token];
    }

    public function logout($currentToken): void
    {
        $currentToken->delete();
    }
}