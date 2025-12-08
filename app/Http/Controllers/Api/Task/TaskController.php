<?php

namespace App\Http\Controllers\Api\Task;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Task\StoreTaskRequest;
use App\Http\Requests\Api\Task\UpdateTaskRequest;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    // Inject task service
    public function __construct(protected TaskService $taskService) {}

    // Get all tasks for current user
    public function index(): JsonResponse
    {
        return response()->json([
            'tasks' => $this->taskService->getAllTasks(),
        ], 200);
    }

    // Store a new task
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = $this->taskService->createTask($request->validated());

        return response()->json([
            'message' => 'Task created successfully',
            'task' => $task,
        ], 201);
    }

    // Display a specific task
    public function show(int $id): JsonResponse
    {
        $task = $this->taskService->getTaskById($id);

        // Check if user is authorized to view this task
        Gate::authorize('viewTask', $task);

        return response()->json([
            'task' => $task,
        ], 200);
    }

    // Update a specific task
    public function update(UpdateTaskRequest $request, int $id): JsonResponse
    {
        $task = $this->taskService->getTaskById($id);

        // Check if user is authorized to update this task
        Gate::authorize('updateTask', $task);

        $updatedTask = $this->taskService->updateTask($id, $request->validated());

        return response()->json([
            'message' => 'Task updated successfully',
            'task' => $updatedTask,
        ], 200);
    }

    // Delete a specific task
    public function destroy(int $id): JsonResponse
    {
        $task = $this->taskService->getTaskById($id);

        // Check if user is authorized to delete this task
        Gate::authorize('deleteTask', $task);

        $this->taskService->deleteTask($id);

        return response()->json([
            'message' => 'Task deleted successfully',
        ], 200);
    }
}
