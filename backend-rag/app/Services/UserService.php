<?php

namespace App\Services;

use App\Models\User;
use App\DTO\User\UpdateUserDTO;
use App\DTO\User\ChangePasswordDTO;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;

class UserService
{
    public function update(int $id, UpdateUserDTO $dto): User
    {
        $user = User::findOrFail($id);

        $payload = [];
        if ($dto->name !== null)      $payload['name']     = $dto->name;
        if ($dto->email !== null)     $payload['email']    = $dto->email;
        if ($dto->roleId !== null)    $payload['role_id']  = $dto->roleId;

        $user->update($payload);

        return $user;
    }

    public function changePassword(int $id, ChangePasswordDTO $dto): bool
    {
        $user = User::findOrFail($id);
        
        if ($dto->newPassword !== $dto->confirmPassword) {
            throw new \InvalidArgumentException('Password confirmation does not match');
        }
        
        // Update password
        $user->password = Hash::make($dto->newPassword);
        $user->save();
        
        return true;
    }

    public function softDelete(int $id): void
    {
        $user = User::findOrFail($id);
        $user->delete();
    }

    public function getAll(): Collection
    {
        return User::with('role')->get();
    }

    public function getById(int $id): User
    {
        return User::with('role')->findOrFail($id);
    }
}
