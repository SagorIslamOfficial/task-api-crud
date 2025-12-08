<?php

namespace App\Services;

use App\Contracts\TaskRepositoryInterface;
use App\Models\Api\Task\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class TaskService
{
    // Inject TaskRepositoryInterface
    public function __construct(protected TaskRepositoryInterface $taskRepositoryInterface) {}

    // Get all tasks for current user
    public function getAllTasks(): Collection
    {
        return $this->taskRepositoryInterface->getByUserId(Auth::id());
    }

    // Get task by id
    public function getTaskById(int $id): Task
    {
        return $this->taskRepositoryInterface->find($id);
    }

    // Create task
    public function createTask(array $data): Task
    {
        $data['user_id'] = Auth::id();

        return $this->taskRepositoryInterface->create($data);
    }

    // Update task
    public function updateTask(int $id, array $data): Task
    {
        return $this->taskRepositoryInterface->update($id, $data);
    }

    // Delete task
    public function deleteTask(int $id): bool
    {
        return $this->taskRepositoryInterface->delete($id);
    }
}
