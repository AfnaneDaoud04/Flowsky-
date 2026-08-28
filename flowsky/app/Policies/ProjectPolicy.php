<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Project $project): bool
    {
        return $project->roleFor($user) !== null;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Project $project): bool
    {
        return $project->roleFor($user) === 'manager';
    }

    public function delete(User $user, Project $project): bool
    {
        return $project->roleFor($user) === 'manager';
    }

    public function restore(User $user, Project $project): bool
    {
        return false;
    }

    public function forceDelete(User $user, Project $project): bool
    {
        return false;
    }

    public function removeMember(User $user, Project $project, User $target): bool
    {
        if ($project->roleFor($user) !== 'manager') {
            return false;
        }

        return $user->id !== $target->id;
    }

    public function leave(User $user, Project $project): bool
    {
        $role = $project->roleFor($user);

        if ($role === null) {
            return false;
        }

        if ($role === 'manager') {
            return $project->managerCount() > 1;
        }

        return true;
    }
}