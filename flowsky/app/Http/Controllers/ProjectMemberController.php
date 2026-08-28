<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Events\MemberRemoved;
use App\Notifications\RemovedFromProject;
use App\Notifications\MemberLeftProject;
use Illuminate\Support\Facades\Auth;

class ProjectMemberController extends Controller
{
    /**
     * Un manager retire un autre membre du projet.
     */
    public function destroy(Project $project, User $user)
    {
        $this->authorize('removeMember', [$project, $user]);

        $this->detach($project, $user);

        event(new MemberRemoved($project, $user, Auth::user()));

        // On informe la personne retirée qu'elle a perdu l'accès au projet
        $user->notify(new RemovedFromProject($project));

        return back()->with('success', "{$user->name} a été retiré(e) du projet.");
    }

    /**
     * L'utilisateur connecté quitte volontairement le projet.
     */
    public function leave(Project $project)
    {
        $this->authorize('leave', $project);

        $user = Auth::user();

        $this->detach($project, $user);

        event(new MemberRemoved($project, $user, null));

        // On informe le(s) manager(s) restant(s) du départ
        $project->users()
            ->wherePivot('role', 'manager')
            ->get()
            ->each(fn ($manager) => $manager->notify(new MemberLeftProject($project, $user)));

        return redirect()->route('projects.index')
            ->with('success', 'Vous avez quitté le projet.');
    }

    private function detach(Project $project, User $user): void
    {
        // Retire le membre du projet
        $project->users()->detach($user->id);

        // Le désassigne de toutes les tâches de ce projet (évite les orphelins)
        $taskIds = $project->tasks()->pluck('id');
        $user->assignedTasks()->detach($taskIds);
    }
}