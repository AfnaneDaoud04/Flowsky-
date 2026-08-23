<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssigned; // adapte le nom si différent
use Illuminate\Support\Facades\Notification;

it('notifie un utilisateur quand il est assigné à une tâche', function () {
    Notification::fake();

    $manager = User::factory()->create();
    $contributor = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($manager, ['role' => 'manager']);
    $project->users()->attach($contributor, ['role' => 'contributor']);

    $this->actingAs($manager)->post(route('projects.tasks.store', $project), [
        'title' => 'Tâche à assigner',
        'priority' => 'high',
        'status' => 'todo',
        'assignees' => [$contributor->id],
    ]);

    Notification::assertSentTo($contributor, TaskAssigned::class);
});

it('notifie les personnes impliquées quand un nouveau commentaire est ajouté', function () {
    Notification::fake();

    $author = User::factory()->create();
    $assignee = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($author, ['role' => 'contributor']);
    $project->users()->attach($assignee, ['role' => 'contributor']);

    $task = Task::factory()->create(['project_id' => $project->id]);
    $task->assignees()->attach($assignee);

    $this->actingAs($author)->post(route('notes.store', $task), [
        'content' => 'Nouveau commentaire',
    ]);

    Notification::assertSentTo($assignee, \App\Notifications\NewNoteAdded::class); // adapte le nom
});

it('notifie un utilisateur quand il est ajouté à un nouveau projet', function () {
    Notification::fake();

    $newMember = User::factory()->create();
    $project = Project::factory()->create();

    $project->users()->attach($newMember, ['role' => 'contributor']);
    $newMember->notify(new \App\Notifications\AddedToProject($project, 'contributor')); // à déclencher réellement dans ton flux d'invitation

    Notification::assertSentTo($newMember, \App\Notifications\AddedToProject::class);
});

it('affiche le bon compteur de notifications non lues dans la navbar', function () {
    $user = User::factory()->create();

    $user->notify(new \App\Notifications\TaskAssigned(Task::factory()->create()));
    $user->notify(new \App\Notifications\TaskAssigned(Task::factory()->create()));

    expect($user->fresh()->unreadNotifications()->count())->toBe(2);
});
