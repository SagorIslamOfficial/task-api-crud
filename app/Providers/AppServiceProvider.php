<?php

namespace App\Providers;

use App\Contracts\TaskRepositoryInterface;
use App\Contracts\UserRepositoryInterface;
use App\Models\Api\Task\Task;
use App\Policies\Api\Task\TaskPolicy;
use App\Repositories\TaskRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind TaskRepositoryInterface to TaskRepository
        $this->app->bind(TaskRepositoryInterface::class, TaskRepository::class);

        // Bind UserRepositoryInterface to UserRepository
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register TaskPolicy
        Gate::policy(Task::class, TaskPolicy::class);
    }
}
