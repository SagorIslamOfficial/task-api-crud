<?php

namespace App\Repositories;

use App\Contracts\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserRepository implements UserRepositoryInterface
{
    // Inject User model
    public function __construct(protected User $user) {}

    // Get all users
    public function all(): Collection
    {
        return $this->user->all();
    }

    // Get user by id
    public function find(int $id): User
    {
        return $this->user->findOrFail($id);
    }

    // Create user
    public function create(array $data): User
    {
        return $this->user->create($data);
    }

    // Update user
    public function update(int $id, array $data): User
    {
        $user = $this->user->findOrFail($id);

        $user->update($data);

        return $user->fresh();
    }

    // Delete user
    public function delete(int $id): void
    {
        $user = $this->user->findOrFail($id);
        $user->tokens()->delete(); // Delete all tokens first
        $user->delete();
    }
}
