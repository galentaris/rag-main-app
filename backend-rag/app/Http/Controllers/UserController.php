<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\UserService;
use App\DTO\User\UpdateUserDTO;
use App\DTO\User\ChangePasswordDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserController extends Controller
{
    public function __construct(private UserService $userService) {}

    public function index(): Response
    {
        $users = $this->userService->getAll();

        return response()->json([
            'message' => 'User All Read successfully',
            'user' => $users
        ], 200);
    }

    public function show(int $id): Response
    {
        try {
            $user = $this->userService->getById($id);

            return response()->json([
                'message' => 'User Read successfully',
                'user' => $user
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'User not found'], 404);
        }
    }

    public function update(Request $request, int $id): Response
    {
        $data = $request->validate([
            'name'     => 'sometimes|string',
            'email'    => "sometimes|string|email|unique:users,email,{$id}",
            'role_id'  => 'sometimes|integer|exists:roles,id',
        ]);

        $dto = new UpdateUserDTO(
            $data['name'] ?? null,
            $data['email'] ?? null,
            $data['role_id'] ?? null,
        );

        try {
            $user = $this->userService->update($id, $dto);

            return response()->json([
                'message' => 'User Updated successfully',
                'user' => $user
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'User not found'], 404);
        }
    }

    public function changePassword(Request $request, int $id): Response
    {
        $data = $request->validate([
            'new_password' => 'required|string',
            'confirm_password' => 'required|string|same:new_password',
        ]);

        // Gunakan DTO baru
        $dto = new ChangePasswordDTO(
            $data['new_password'],
            $data['confirm_password']
        );

        try {
            $result = $this->userService->changePassword($id, $dto);
            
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

            return response()->json(['message' => 'User deleted successfully'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'User not found'], 404);
        }
    }
}
