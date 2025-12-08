<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\RegisterRequest;
use App\Http\Requests\Api\Auth\UpdateUserRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    // Register new user
    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated());

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $result['user'],
            'token' => $result['token'],
        ], 201);
    }

    // Login user
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated());

        return response()->json([
            'message' => 'Login successful',
            'user' => $result['user'],
            'token' => $result['token'],
        ], 200);
    }

    // Logout user
    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json([
            'message' => 'Logged out successfully',
        ], 200);
    }

    // Get current authenticated user
    public function me(): JsonResponse
    {
        return response()->json([
            'user' => Auth::user(),
        ], 200);
    }

    // Get all users
    public function users(): JsonResponse
    {
        return response()->json([
            'users' => $this->authService->getAllUsers(),
        ], 200);
    }

    // Get single user
    public function show(int $id): JsonResponse
    {
        return response()->json([
            'user' => $this->authService->getUserById($id),
        ], 200);
    }

    // Update user
    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        $user = $this->authService->updateUser($id, $request->validated());

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user,
        ], 200);
    }

    // Delete user
    public function destroy(int $id): JsonResponse
    {
        $this->authService->deleteUser($id);

        return response()->json([
            'message' => 'User deleted successfully',
        ], 200);
    }
}
