<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->canManageProjects();
    }

    public function update(User $user, Task $task): bool
    {
        return $user->canManageProjects();
    }

    /**
     * Allow project managers on all tasks, or Staff strictly on tasks assigned to them.
     */
    public function updateStatus(User $user, Task $task): bool
    {
        if ($user->canManageProjects()) {
            return true;
        }

        return $task->assigned_to !== null && $task->assigned_to === $user->id;
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->canManageProjects();
    }
}
