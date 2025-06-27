<?php

namespace App\Services;

use App\Models\User;
use App\DTO\Request\User\UpdateUserDTO;
use App\DTO\Request\User\ChangePasswordDTO;
use App\DTO\Request\User\AssignProjectDTO;
use App\DTO\Request\User\UnassignProjectDTO;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;

class UserService
{
    public function update(int $id, array $validatedData): User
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
        $user->load('role');

        return $user;
    }

    public function changePassword(int $id, array $validatedData): void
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
    }

    public function softDelete(int $id): void
    {
        $user = User::findOrFail($id);
        $user->delete();
    }

    public function getAll(): Collection
    {
        return User::with(['role', 'projects'])->get();
    }

    public function getById(int $id): User
    {
        return User::with(['role', 'projects'])->findOrFail($id);
    }

    public function assignProjects(int $userId, array $validatedData): User
    {
        $dto = new AssignProjectDTO($validatedData['project_ids']);
        
        $user = User::findOrFail($userId);
        
        // Check if user has Admin role - prevent assigning projects to Admin users
        if ($user->hasRole('Admin')) {
            throw new \InvalidArgumentException('Projects can only be assigned to users with PIC Project role. Cannot assign projects to Admin users.');
        }
        
        // Check if user has PIC Project role
        if (!$user->hasRole('PIC Project')) {
            throw new \InvalidArgumentException('Projects can only be assigned to users with PIC Project role.');
        }
        
        $user->projects()->sync($dto->projectIds);
        $user->load('projects');

        return $user;
    }

    public function unassignProjects(int $userId, array $validatedData): User
    {
        $dto = new UnassignProjectDTO($validatedData['project_ids']);
        
        $user = User::findOrFail($userId);
        
        // Remove the specified projects from the user
        $user->projects()->detach($dto->projectIds);
        $user->load('projects');

        return $user;
    }
}
