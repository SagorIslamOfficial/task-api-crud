<?php

namespace App\Contracts;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    // Get all users
    public function all(): Collection;

    // Get user by id
    public function find(int $id): User;

    // Create user
    public function create(array $data): User;

    // Update user
    public function update(int $id, array $data): User;

    // Delete user
    public function delete(int $id): void;
}
