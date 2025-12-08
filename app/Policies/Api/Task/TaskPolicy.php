<?php

namespace App\Policies\Api\Task;

use App\Models\Api\Task\Task;
use App\Models\User;

class TaskPolicy
{
    // Determine if user can view the task
    public function viewTask(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    // Determine if user can update the task
    public function updateTask(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    // Determine if user can delete the task
    public function deleteTask(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }
}
