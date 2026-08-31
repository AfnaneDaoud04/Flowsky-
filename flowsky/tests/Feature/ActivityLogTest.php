<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

it('enregistre une activité quand une tâche est créée', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($user, ['role' => 'contributor']);

    $this->actingAs($user)->post(route('projects.tasks.store', $project), [
        'title' => 'Nouvelle tâche',
        'priority' => 'medium',
        'status' => 'todo',
    ]);

    $this->assertDatabaseHas('activities', [
        'project_id' => $project->id,
        'user_id' => $user->id,
    ]);
});

it('enregistre une activité quand le statut d\'une tâche change', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($user, ['role' => 'contributor']);
    $task = Task::factory()->create(['project_id' => $project->id, 'status' => 'todo']);
    $task->assignees()->attach($user);

    $this->actingAs($user)->patch(route('tasks.updateStatus', $task), ['status' => 'done']);

    $this->assertDatabaseHas('activities', [
        'project_id' => $project->id,
        'user_id' => $user->id,
    ]);
});

it('enregistre une activité quand un membre est ajouté au projet', function () {
    $manager = User::factory()->create();
    $newMember = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($manager, ['role' => 'manager']);
    $project->users()->attach($newMember, ['role' => 'contributor']);

    $this->actingAs($manager);
    event(new \App\Events\MemberAdded($project, $newMember, 'contributor'));

    $this->assertDatabaseHas('activities', [
        'project_id' => $project->id,
        'user_id' => $manager->id,
    ]);
});

it('affiche le fil d\'activité en ordre chronologique sur la page projet', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($user, ['role' => 'manager']);

    \App\Models\Activity::factory()->create([
        'project_id' => $project->id,
        'user_id' => $user->id,
        'description' => 'Ancienne activité',
        'created_at' => now()->subHours(2),
    ]);
    \App\Models\Activity::factory()->create([
        'project_id' => $project->id,
        'user_id' => $user->id,
        'description' => 'Activité récente',
        'created_at' => now(),
    ]);

    $response = $this->actingAs($user)->get(route('projects.show', $project));

    $response->assertSeeInOrder(['Activité récente', 'Ancienne activité']);
});
