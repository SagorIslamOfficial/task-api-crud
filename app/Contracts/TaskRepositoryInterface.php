<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface TaskRepositoryInterface
{
    // Get all tasks by user id
    public function getByUserId(int $userId): Collection;

    // Get task by id
    public function find(int $id);

    // Create task
    public function create(array $data);

    // Update task
    public function update(int $id, array $data);

    // Delete task
    public function delete(int $id);
}
