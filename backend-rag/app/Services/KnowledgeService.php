<?php

namespace App\Services;

use App\Models\Knowledge;
use App\DTO\Request\Knowledge\CreateKnowledgeDTO;
use App\DTO\Request\Knowledge\UpdateKnowledgeDTO;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Jobs\ProcessKnowledge;
use App\Jobs\DeleteKnowledgeFromVectorDB;

class KnowledgeService
{
    public function getAll()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $query = Knowledge::with(['project', 'creator']);

        if ($user->role->name === 'Admin') {
            // Admin hanya bisa melihat knowledge umum (project_id = 1)
            $query->where('project_id', 1);
        } elseif ($user->role->name === 'PIC Project') {
            // PIC Project bisa melihat knowledge proyeknya sendiri
            $userProjectIds = $user->projects()->pluck('id')->all();
            $query->whereIn('project_id', $userProjectIds);
        }

        return $query->get();
    }

    public function getById(int $id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $knowledge = Knowledge::with(['project', 'creator'])->findOrFail($id);

        // Admin hanya bisa melihat knowledge umum (project_id = 1)
        if ($user->role->name === 'Admin' && $knowledge->project_id != 1) {
            abort(403, 'You are not authorized to view this knowledge.');
        }

        // PIC Project hanya bisa melihat knowledge untuk project mereka
        if ($user->role->name === 'PIC Project') {
            $userProjectIds = $user->projects()->pluck('id')->all();
            if (!in_array($knowledge->project_id, $userProjectIds)) {
                abort(403, 'You are not authorized to view this knowledge.');
            }
        }

        return $knowledge;
    }

    public function create(CreateKnowledgeDTO $dto): Knowledge
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $projectId = ($dto->type === 'general') ? 1 : $dto->projectId;

        // Validasi Otorisasi - do this before storing file
        if ($user->role->name === 'Admin' && $projectId != 1) {
            abort(403, 'Admin can only manage general knowledge.');
        }

        if ($user->role->name === 'PIC Project') {
            if ($projectId == 1) {
                abort(403, 'PIC Project cannot manage general knowledge.');
            }
            
            if (!$user->projects()->where('project_id', $projectId)->exists()) {
                abort(403, 'You are not authorized to manage knowledge for this project.');
            }
        }

        // Only process file after authorization passes
        $filePath = null;
        if ($dto->file) {
            $fileName = Str::slug($dto->title) . '-' . time() . '.' . $dto->file->getClientOriginalExtension();
            $filePath = $dto->file->storeAs('knowledge', $fileName, 'public');
        }

        $knowledge = Knowledge::create([
            'title' => $dto->title, 'content' => $dto->content, 'file_path' => $filePath,
            'project_id' => $projectId, 'type' => $dto->type, 'created_by' => $user->id,
        ]);

        ProcessKnowledge::dispatch($knowledge);

        return $knowledge;
    }

    public function update(int $id, UpdateKnowledgeDTO $dto): Knowledge
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $knowledge = Knowledge::findOrFail($id);
        // Validasi otorisasi - do this before processing file
        if ($user->role->name === 'Admin' && $knowledge->project_id != 1) {
            abort(403, 'Admin can only manage general knowledge.');
        }

        if ($user->role->name === 'PIC Project') {
            if ($knowledge->project_id == 1) {
                abort(403, 'PIC Project cannot manage general knowledge.');
            }
            
            $userProjectIds = $user->projects()->pluck('id')->all();
            if (!in_array($knowledge->project_id, $userProjectIds)) {
                abort(403, 'You are not authorized to manage knowledge for this project.');
            }
        }

        $payload = [];
        
        if ($dto->title !== null) $payload['title'] = $dto->title;
        if ($dto->content !== null) $payload['content'] = $dto->content;
        if ($dto->type !== null) $payload['type'] = $dto->type;
        
        // Check project authorization before updating
        if ($dto->type !== null || $dto->projectId !== null) {
            $newProjectId = ($dto->type === 'general') ? 1 : ($dto->projectId ?? $knowledge->project_id);
            
            // Re-validate authorization with the new project
            if ($user->role->name === 'Admin' && $newProjectId != 1) {
                abort(403, 'Admin can only manage general knowledge.');
            }

            if ($user->role->name === 'PIC Project') {
                if ($newProjectId == 1) {
                    abort(403, 'PIC Project cannot manage general knowledge.');
                }
                
                if (!$user->projects()->where('project_id', $newProjectId)->exists()) {
                    abort(403, 'You are not authorized to manage knowledge for this project.');
                }
            }
            
            $payload['project_id'] = $newProjectId;
        }

        // Handle file upload if a new file is provided
        if ($dto->file) {
            if (!empty($knowledge->file_path) && Storage::disk('public')->exists($knowledge->file_path)) {
                Storage::disk('public')->delete($knowledge->file_path);
            }
            $fileName = Str::slug($dto->title ?? $knowledge->title) . '-' . time() . '.' . $dto->file->getClientOriginalExtension();
            $payload['file_path'] = $dto->file->storeAs('knowledge', $fileName, 'public');
        }
        // Handle file rename when title changes but no new file is uploaded
        elseif ($dto->title !== null && !empty($knowledge->file_path) && Storage::disk('public')->exists($knowledge->file_path)) {
            $currentPath = $knowledge->file_path;
            $pathInfo = pathinfo($currentPath);
            $extension = $pathInfo['extension'] ?? '';
            
            // Generate new filename based on new title
            $newFileName = Str::slug($dto->title) . '-' . time() . '.' . $extension;
            $newPath = 'knowledge/' . $newFileName;
            
            // Rename file in storage
            if (Storage::disk('public')->move($currentPath, $newPath)) {
                $payload['file_path'] = $newPath;
            }
        }

        $knowledge->update($payload);
        ProcessKnowledge::dispatch($knowledge);

        return $knowledge;
    }

    public function delete(int $id): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $knowledge = Knowledge::with('project')->findOrFail($id);

        $knowledgeId = $knowledge->id;
        $projectName = $knowledge->project->name;

        
        if (!$knowledge) {
            throw new ModelNotFoundException("Knowledge with ID {$id} not found");
        }
        
        // Validasi otorisasi
        if ($user->role->name === 'Admin' && $knowledge->project_id != 1) {
            abort(403, 'Admin can only manage general knowledge.');
        }

        if ($user->role->name === 'PIC Project') {
            if ($knowledge->project_id == 1) {
                abort(403, 'PIC Project cannot manage general knowledge.');
            }
            
            $userProjectIds = $user->projects()->pluck('id')->all();
            if (!in_array($knowledge->project_id, $userProjectIds)) {
                abort(403, 'You are not authorized to manage knowledge for this project.');
            }
        }
        
        $knowledge->delete();

        DeleteKnowledgeFromVectorDB::dispatch($knowledgeId, $projectName);
    }

    public function getByProjectId(int $projectId)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Admin hanya bisa melihat knowledge umum (project_id = 1)
        if ($user->role->name === 'Admin' && $projectId != 1) {
            abort(403, 'Admin can only access general knowledge.');
        }

        // PIC Project hanya bisa melihat knowledge untuk project mereka
        if ($user->role->name === 'PIC Project') {
            $userProjectIds = $user->projects()->pluck('id')->all();
            if (!in_array($projectId, $userProjectIds)) {
                abort(403, 'You are not authorized to view knowledge for this project.');
            }
        }

        return Knowledge::with(['project', 'creator'])
            ->where('project_id', $projectId)
            ->get();
    }
}