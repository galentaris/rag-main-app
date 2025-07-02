<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\KnowledgeService;
use App\DTO\Request\Knowledge\CreateKnowledgeDTO;
use App\DTO\Request\Knowledge\UpdateKnowledgeDTO;
use App\Http\Resources\KnowledgeResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Http\JsonResponse;

class KnowledgeController extends Controller
{
    public function __construct(private KnowledgeService $knowledgeService) {}

    public function index(): Response
    {
        try {
            $knowledges = $this->knowledgeService->getAll();
            return response()->json([
                'message' => 'Knowledge retrieved successfully',
                'knowledge' => KnowledgeResource::collection($knowledges)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function show(int $id): Response
    {
        try {
            $knowledge = $this->knowledgeService->getById($id);
            return response()->json([
                'message' => 'Knowledge retrieved successfully',
                'knowledge' => new KnowledgeResource($knowledge)
            ]);
        } catch (ModelNotFoundException) {
            return response()->json([
                'message' => 'Knowledge not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function store(Request $request): Response
    {
        try {
            $data = $request->validate([
                'title' => 'required|string|max:255', 'content' => 'nullable|string',
                'file' => 'required|file|mimes:md,txt|max:10240',
                'type' => 'required|in:general,specific',
                'project_id' => 'required_if:type,specific|exists:projects,id',
            ]);

            $dto = new CreateKnowledgeDTO(
                $data['title'], $data['type'], $data['content'] ?? null,
                $request->file('file'), $data['project_id'] ?? null
            );

            $knowledge = $this->knowledgeService->create($dto);
            return response()->json([
                'message' => 'Knowledge created successfully',
                'knowledge' => new KnowledgeResource($knowledge)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function update(Request $request, int $id): Response
    {
        try {
            $data = $request->validate([
                'title' => 'nullable|string|max:255',
                'content' => 'nullable|string',
                'file' => 'nullable|file|mimes:md,txt|max:10240', 
                'type' => 'nullable|in:general,specific',
                'project_id' => 'nullable|required_if:type,specific|exists:projects,id',
            ]);

            $dto = new UpdateKnowledgeDTO(
                $data['title'] ?? null,
                $data['type'] ?? null,
                $data['content'] ?? null,
                $request->file('file'),
                $data['project_id'] ?? null
            );

            $knowledge = $this->knowledgeService->update($id, $dto);
            return response()->json([
                'message' => 'Knowledge updated successfully',
                'knowledge' => new KnowledgeResource($knowledge)
            ]);
        } catch (ModelNotFoundException) {
            return response()->json([
                'message' => 'Knowledge not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function destroy(int $id): Response
    {
        try {
            $this->knowledgeService->delete($id);
            
            return response()->json([
                'message' => 'Knowledge deleted successfully'
            ]);
        } catch (ModelNotFoundException) {
            return response()->json([
                'message' => 'Knowledge not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function getByProject(Request $request): Response
    {
        try {
            $request->validate([
                'project_id' => 'required|integer|exists:projects,id',
            ]);

            $projectId = $request->query('project_id');
            $knowledges = $this->knowledgeService->getByProjectId($projectId);
            
            return response()->json([
                'message' => 'Project knowledge retrieved successfully',
                'knowledge' => KnowledgeResource::collection($knowledges)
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

    public function streamFile(int $id): BinaryFileResponse|JsonResponse
    {
        try {
            // Service akan melakukan semua validasi otorisasi (apakah user boleh lihat?)
            $knowledge = $this->knowledgeService->getById($id);

            // Pastikan file path ada dan filenya benar-benar ada di storage
            if (!$knowledge->file_path || !Storage::disk('local')->exists($knowledge->file_path)) {
                return response()->json(['message' => 'File not found for this knowledge entry.'], 404);
            }

            $path = Storage::disk('local')->path($knowledge->file_path);

            // Kembalikan file sebagai stream. Ini aman dan efisien.
            return response()->file($path);

        } catch (ModelNotFoundException) {
            return response()->json(['message' => 'Knowledge not found'], 404);
        } catch (\Exception $e) {
            // Menangkap abort(403) dari service jika user tidak punya akses
            return response()->json(['message' => 'Unauthorized action.'], 403);
        }
    }

}
