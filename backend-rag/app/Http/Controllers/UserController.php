<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\UserService;
use App\Http\Resources\UserResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserController extends Controller
{
    public function __construct(private UserService $userService) {}

    public function index(): Response
    {
        $users = $this->userService->getAll();
        
        return response()->json([
            'message' => 'User All Read successfully',
            'user' => UserResource::collection($users)
        ], 200);
    }

    public function show(int $id): Response
    {
        try {
            $user = $this->userService->getById($id);
            
            return response()->json([
                'message' => 'User Read successfully',
                'user' => new UserResource($user)
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'User not found'], 404);
        }
    }

    public function update(Request $request, int $id): Response
    {
        $validatedData = $request->validate([
            'name'     => 'sometimes|string',
            'email'    => "sometimes|string|email|unique:users,email,{$id}",
            'role_id'  => 'sometimes|integer|exists:roles,id',
        ]);

        try {
            $user = $this->userService->update($id, $validatedData);
            
            return response()->json([
                'message' => 'User Updated successfully',
                'user' => new UserResource($user)
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'User not found'], 404);
        }
    }

    public function changePassword(Request $request, int $id): Response
    {
        $validatedData = $request->validate([
            'new_password' => 'required|string',
            'confirm_password' => 'required|string|same:new_password',
        ]);

        try {
            $this->userService->changePassword($id, $validatedData);
            
            return response()->json([
                'message' => 'Password changed successfully'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'User not found'], 404);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function destroy(int $id): Response
    {
        try {
            $this->userService->softDelete($id);
            
            return response()->json([
                'message' => 'User deleted successfully'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'User not found'], 404);
        }
    }

    public function assignProjects(Request $request, int $id): Response
    {
        $validatedData = $request->validate([
            'project_ids' => 'required|array',
            'project_ids.*' => 'integer|exists:projects,id'
        ]);

        try {
            $user = $this->userService->assignProjects($id, $validatedData);
            
            return response()->json([
                'message' => 'Projects assigned successfully to user',
                'user' => new UserResource($user)
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'User not found'], 404);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function unassignProjects(Request $request, int $id): Response
    {
        $validatedData = $request->validate([
            'project_ids' => 'required|array',
            'project_ids.*' => 'integer|exists:projects,id'
        ]);

        try {
            $user = $this->userService->unassignProjects($id, $validatedData);
            
            return response()->json([
                'message' => 'Projects unassigned successfully from user',
                'user' => new UserResource($user)
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'User not found'], 404);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
