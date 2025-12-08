<?php

namespace App\Repositories;

use App\Contracts\TaskRepositoryInterface;
use App\Models\Api\Task\Task;
use Illuminate\Database\Eloquent\Collection;

class TaskRepository implements TaskRepositoryInterface
{
    // Inject Task model
    public function __construct(protected Task $task) {}

    // Get all tasks by user id
    public function getByUserId(int $userId): Collection
    {
        return $this->task->where('user_id', $userId)->get();
    }

    // Get task by id
    public function find(int $id): Task
    {
        return $this->task->findOrFail($id);
    }

    // Create task
    public function create(array $data): Task
    {
        return $this->task->create($data);
    }

    // Update task
    public function update(int $id, array $data): Task
    {
        $task = $this->task->findOrFail($id);

        $task->update($data);

        return $task->fresh();
    }

    // Delete task
    public function delete(int $id): bool
    {
        return $this->task->findOrFail($id)->delete();
    }
}
