<?php

namespace App\Services;

use App\Models\User;
use App\DTO\Request\User\UpdateUserDTO;
use App\DTO\Request\User\ChangePasswordDTO;
use App\DTO\Request\User\AssignProjectDTO;
use App\DTO\Response\User\UserResponseDTO;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;

class UserService
{
    public function update(int $id, array $validatedData): UserResponseDTO
    {
        $dto = new UpdateUserDTO(
            $validatedData['name'] ?? null,
            $validatedData['email'] ?? null,
            $validatedData['role_id'] ?? null,
        );

        $user = User::findOrFail($id);

        $payload = [];
        if ($dto->name !== null)      $payload['name']     = $dto->name;
        if ($dto->email !== null)     $payload['email']    = $dto->email;
        if ($dto->roleId !== null)    $payload['role_id']  = $dto->roleId;

        $user->update($payload);

        return new UserResponseDTO(
            message: 'User Updated successfully',
            user: $user
        );
    }

    public function changePassword(int $id, array $validatedData): UserResponseDTO
    {
        $dto = new ChangePasswordDTO(
            $validatedData['new_password'],
            $validatedData['confirm_password']
        );
        
        $user = User::findOrFail($id);
        
        if ($dto->newPassword !== $dto->confirmPassword) {
            throw new \InvalidArgumentException('Password confirmation does not match');
        }
        
        // Update password
        $user->password = Hash::make($dto->newPassword);
        $user->save();
        
        return new UserResponseDTO(
            message: 'Password changed successfully'
        );
    }

    public function softDelete(int $id): UserResponseDTO
    {
        $user = User::findOrFail($id);
        $user->delete();

        return new UserResponseDTO(
            message: 'User deleted successfully'
        );
    }

    public function getAll(): UserResponseDTO
    {
        $users = User::with('role')->get();
        
        return new UserResponseDTO(
            message: 'User All Read successfully',
            users: $users
        );
    }

    public function getById(int $id): UserResponseDTO
    {
        $user = User::with('role')->findOrFail($id);
        
        return new UserResponseDTO(
            message: 'User Read successfully',
            user: $user
        );
    }

    public function assignProjects(int $userId, array $validatedData): UserResponseDTO
    {
        $dto = new AssignProjectDTO($validatedData['project_ids']);
        
        $user = User::findOrFail($userId);
        $user->projects()->sync($dto->projectIds);

        return new UserResponseDTO(
            message: 'Projects assigned successfully to user',
            user: $user->load('projects')
        );
    }
}
