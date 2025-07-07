<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use App\DTO\Request\Project\CreateProjectDTO;
use App\DTO\Request\Project\UpdateProjectDTO;
use App\DTO\Request\Project\AssignUserDTO;
use App\DTO\Request\Project\UnassignUserDTO;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;
use App\Jobs\CreateQdrantCollection;
use App\Jobs\UpdateQdrantCollectionName;
use App\Jobs\DeleteQdrantCollection;

class ProjectService
{
    public function getAll(): Collection
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->hasRole('Admin')) {
            $projects = Project::withCount('users')->get();
        } 
        // PIC Project can only see assigned projects
        else if ($user->hasRole('PIC Project')) {
            $projects = $user->projects()->get();
        }

        else if ($user->hasRole('User')) {
            $projects = Project::all();
        }

        if ($projects->isEmpty()) {
            throw new \Exception('No projects found');
        }
        return $projects;
    }

    public function getById(int $id): Project
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Admin can access any project
        if ($user->hasRole('Admin')) {
            $project = Project::with('users.role')->findOrFail($id);
        } 
        // PIC Project can only access assigned projects
        else if ($user->hasRole('PIC Project')) {
            $project = $user->projects()->with('users.role')->findOrFail($id);
        }
        if (!$project) {
            throw new \Exception('Project not found');
        }

        return $project;
    }

    public function create(array $validatedData): Project
    {
        $dto = new CreateProjectDTO($validatedData['name']);
        $project = Project::create(['name' => $dto->name]);

        CreateQdrantCollection::dispatch($project->id);

        return $project;
    }

    public function update(int $id, array $validatedData): Project
    {
        $dto = new UpdateProjectDTO($validatedData['name'] ?? null);
        $project = Project::findOrFail($id);
        
        $payload = [];
        if ($dto->name !== null) {
            $payload['name'] = $dto->name;
        }

        if (!empty($payload)) {
            $project->update($payload);
        }

        return $project;
    }

    public function delete(int $id): void
    {
        $project = Project::findOrFail($id);
        // Jangan biarkan project General (ID 1) dihapus
        if ($project->id === 1) {
            throw new \Exception("The 'General' project cannot be deleted.");
        }
        $projectId = $project->id;

        $project->delete();

        DeleteQdrantCollection::dispatch($projectId);
    }

    public function assignUsers(int $projectId, array $validatedData): Project
    {
        $dto = new AssignUserDTO($validatedData['user_ids']);
        
        // Check for duplicate user IDs in the input array
        $counts = array_count_values($dto->userIds);
        $duplicates = array_filter($counts, function($count) {
            return $count > 1;
        });
        
        if (!empty($duplicates)) {
            $duplicateIds = array_keys($duplicates);
            throw new \InvalidArgumentException('Duplicate user IDs detected in the request: ' . implode(', ', $duplicateIds));
        }
        
        $project = Project::findOrFail($projectId);
        
        // Check if any users are admins (cannot add admin users to projects)
        $adminUsers = User::whereIn('id', $dto->userIds)
            ->whereHas('role', function($query) {
                $query->where('name', 'Admin');
            })
            ->pluck('name')
            ->toArray();
            
        if (count($adminUsers) > 0) {
            throw new \InvalidArgumentException('Admin users cannot be assigned to projects: ' . implode(', ', $adminUsers));
        }
        
        // Check if any users are already assigned to the project
        $existingUsers = $project->users()->whereIn('id', $dto->userIds)->pluck('name')->toArray();
        if (count($existingUsers) > 0) {
            throw new \InvalidArgumentException('The following users are already assigned to this project: ' . implode(', ', $existingUsers));
        }
        
        // Attach new users (using attach instead of sync to add without removing existing)
        $project->users()->attach($dto->userIds);
        $project->load('users.role');

        return $project;
    }

    public function unassignUsers(int $projectId, array $validatedData): Project
    {
        $dto = new UnassignUserDTO($validatedData['user_ids']);
        
        // Check for duplicate user IDs in the input array
        $counts = array_count_values($dto->userIds);
        $duplicates = array_filter($counts, function($count) {
            return $count > 1;
        });
        
        if (!empty($duplicates)) {
            $duplicateIds = array_keys($duplicates);
            throw new \InvalidArgumentException('Duplicate user IDs detected in the request: ' . implode(', ', $duplicateIds));
        }
        
        $project = Project::findOrFail($projectId);
        
        // Check if all users are currently assigned to the project
        $currentUserIds = $project->users->pluck('id')->toArray();
        $nonExistingUsers = array_diff($dto->userIds, $currentUserIds);
        
        if (count($nonExistingUsers) > 0) {
            throw new \InvalidArgumentException('Some users are not currently assigned to this project and cannot be unassigned');
        }
        
        // Remove the specified users from the project
        $project->users()->detach($dto->userIds);
        $project->load('users.role');

        return $project;
    }
}