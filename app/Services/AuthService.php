<?php

namespace App\Services;

use App\Contracts\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    // Inject UserRepositoryInterface
    public function __construct(protected UserRepositoryInterface $userRepository) {}

    // Register new user
    public function register(array $data): array
    {
        $user = $this->userRepository->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    // Login user
    public function login(array $credentials): array
    {
        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['These credentials do not match our records.'],
            ]);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    // Logout user (delete current token)
    public function logout(): void
    {
        Auth::user()->currentAccessToken()->delete();
    }

    // Get all users
    public function getAllUsers(): Collection
    {
        return $this->userRepository->all();
    }

    // Get single user
    public function getUserById(int $id): User
    {
        return $this->userRepository->find($id);
    }

    // Update user
    public function updateUser(int $id, array $data): User
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->userRepository->update($id, $data);
    }

    // Delete user
    public function deleteUser(int $id): void
    {
        $this->userRepository->delete($id);
    }
}
