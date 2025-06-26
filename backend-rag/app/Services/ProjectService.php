<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use App\DTO\Request\Project\CreateProjectDTO;
use App\DTO\Request\Project\UpdateProjectDTO;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class ProjectService
{
    public function getAll(): Collection
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->hasRole('Admin')) {
            $projects = Project::withCount('users')->latest()->get();
        } 
        // PIC Project can only see assigned projects
        else if ($user->hasRole('PIC Project')) {
            $projects = $user->projects()->latest()->get();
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
            $project = Project::with('users')->findOrFail($id);
        } 
        // PIC Project can only access assigned projects
        else if ($user->hasRole('PIC Project')) {
            $project = $user->projects()->findOrFail($id);
        }
        if (!$project) {
            throw new \Exception('Project not found');
        }

        return $project;
    }

    public function create(array $validatedData): Project
    {
        $dto = new CreateProjectDTO($validatedData['name']);
        return Project::create(['name' => $dto->name]);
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
        $project->delete();
    }
}