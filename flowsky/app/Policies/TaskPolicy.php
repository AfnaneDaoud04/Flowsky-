<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{

    public function viewAny(User $user): bool
    {
        return false;
    }

  public function view(User $user, Task $task): bool
{
    return $task->project->users->contains($user);
}

public function create(User $user, Project $project): bool
{
    return in_array($project->roleFor($user), ['manager', 'contributor']);
}

public function update(User $user, Task $task): bool
{
    $role = $task->project->roleFor($user);
    return $role === 'manager' || ($role === 'contributor' && $task->assignees->contains($user));
}

    public function delete(User $user, Task $task): bool
    {
        $role = $task->project->roleFor($user);
        return $role === 'manager' || $task->created_by === $user->id;
    }

    public function restore(User $user, Task $task): bool
    {
        return false;
    }

    public function forceDelete(User $user, Task $task): bool
    {
        return false;
    }
}