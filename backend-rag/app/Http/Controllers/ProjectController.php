<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\ProjectService;
use App\Http\Resources\ProjectResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProjectController extends Controller
{
    public function __construct(private ProjectService $projectService) {}

    public function index(): Response
    {
        try {
            $projects = $this->projectService->getAll();
            
            return response()->json([
                'message' => 'Projects retrieved successfully',
                'projects' => ProjectResource::collection($projects)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function store(Request $request): Response
    {
        $validatedData = $request->validate(['name' => 'required|string|max:255']);
        
        $project = $this->projectService->create($validatedData);
        
        return response()->json([
            'message' => 'Project created successfully',
            'project' => new ProjectResource($project)
        ], 201);
    }

    public function show(int $id): Response
    {
        try {
            $project = $this->projectService->getById($id);
            
            return response()->json([
                'message' => 'Project retrieved successfully',
                'project' => new ProjectResource($project)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function update(Request $request, int $id): Response
    {
        $validatedData = $request->validate(['name' => "sometimes|string|max:255|unique:projects,name,{$id}"]);
        
        try {
            $project = $this->projectService->update($id, $validatedData);
            
            return response()->json([
                'message' => 'Project updated successfully',
                'project' => new ProjectResource($project)
            ]);
        } catch (ModelNotFoundException) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }
    }

    public function destroy(int $id): Response
    {
        try {
            $this->projectService->delete($id);
            
            return response()->json([
                'message' => 'Project deleted successfully'
            ]);
        } catch (ModelNotFoundException) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function assignUsers(Request $request, int $id): Response
    {
        $validatedData = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'integer|exists:users,id'
        ]);

        try {
            $project = $this->projectService->assignUsers($id, $validatedData);
            
            return response()->json([
                'message' => 'Users assigned successfully to project',
                'project' => new ProjectResource($project)
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Project not found'], 404);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function unassignUsers(Request $request, int $id): Response
    {
        $validatedData = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'integer|exists:users,id'
        ]);

        try {
            $project = $this->projectService->unassignUsers($id, $validatedData);
            
            return response()->json([
                'message' => 'Users unassigned successfully from project',
                'project' => new ProjectResource($project)
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Project not found'], 404);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}