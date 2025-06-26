<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\UserService;
use App\DTO\Response\User\UserResponseDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserController extends Controller
{
    public function __construct(private UserService $userService) {}

    public function index(): Response
    {
        $responseDTO = $this->userService->getAll();

        return response()->json($responseDTO->toArray(), 200);
    }

    public function show(int $id): Response
    {
        try {
            $responseDTO = $this->userService->getById($id);

            return response()->json($responseDTO->toArray(), 200);
        } catch (ModelNotFoundException $e) {
            $errorResponse = new UserResponseDTO(message: 'User not found');
            return response()->json($errorResponse->toArray(), 404);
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
            $responseDTO = $this->userService->update($id, $validatedData);

            return response()->json($responseDTO->toArray(), 200);
        } catch (ModelNotFoundException $e) {
            $errorResponse = new UserResponseDTO(message: 'User not found');
            return response()->json($errorResponse->toArray(), 404);
        }
    }

    public function changePassword(Request $request, int $id): Response
    {
        $validatedData = $request->validate([
            'new_password' => 'required|string',
            'confirm_password' => 'required|string|same:new_password',
        ]);

        try {
            $responseDTO = $this->userService->changePassword($id, $validatedData);
            
            return response()->json($responseDTO->toArray(), 200);
        } catch (ModelNotFoundException $e) {
            $errorResponse = new UserResponseDTO(message: 'User not found');
            return response()->json($errorResponse->toArray(), 404);
        } catch (\InvalidArgumentException $e) {
            $errorResponse = new UserResponseDTO(message: $e->getMessage());
            return response()->json($errorResponse->toArray(), 400);
        }
    }

    public function destroy(int $id): Response
    {
        try {
            $responseDTO = $this->userService->softDelete($id);

            return response()->json($responseDTO->toArray(), 200);
        } catch (ModelNotFoundException $e) {
            $errorResponse = new UserResponseDTO(message: 'User not found');
            return response()->json($errorResponse->toArray(), 404);
        }
    }

    public function assignProjects(Request $request, int $id): Response
    {
        $validatedData = $request->validate([
            'project_ids' => 'required|array',
            'project_ids.*' => 'integer|exists:projects,id'
        ]);

        try {
            $responseDTO = $this->userService->assignProjects($id, $validatedData);

            return response()->json($responseDTO->toArray(), 200);
        } catch (ModelNotFoundException $e) {
            $errorResponse = new UserResponseDTO(message: 'User not found');
            return response()->json($errorResponse->toArray(), 404);
        }
    }
}
