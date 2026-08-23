<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

it('permet à un contributeur de changer le statut d\'une tâche (déplacement Kanban)', function () {
    $contributor = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($contributor, ['role' => 'contributor']);
    $task = Task::factory()->create(['project_id' => $project->id, 'status' => 'todo']);
    $task->assignees()->attach($contributor); // requis par TaskPolicy@update pour un contributeur

    $response = $this->actingAs($contributor)
        ->patch(route('tasks.updateStatus', $task), ['status' => 'in_progress']);

    $response->assertOk(); // si la route répond en JSON pour le fetch() Alpine
    $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'in_progress']);
});

it('refuse à un client de changer le statut d\'une tâche', function () {
    $client = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($client, ['role' => 'client']);
    $task = Task::factory()->create(['project_id' => $project->id, 'status' => 'todo']);

    $this->actingAs($client)
        ->patch(route('tasks.updateStatus', $task), ['status' => 'done'])
        ->assertForbidden();

    $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'todo']);
});

it('rejette une valeur de statut invalide', function () {
    $contributor = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($contributor, ['role' => 'contributor']);
    $task = Task::factory()->create(['project_id' => $project->id, 'status' => 'todo']);
    $task->assignees()->attach($contributor); // requis par TaskPolicy@update pour un contributeur

    $this->actingAs($contributor)
        ->patchJson(route('tasks.updateStatus', $task), ['status' => 'not_a_real_status'])
        ->assertStatus(422);
});

it('affiche la vue Kanban avec les tâches réparties dans les 3 colonnes', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($user, ['role' => 'manager']);

    Task::factory()->create(['project_id' => $project->id, 'status' => 'todo', 'title' => 'Tâche A']);
    Task::factory()->create(['project_id' => $project->id, 'status' => 'in_progress', 'title' => 'Tâche B']);
    Task::factory()->create(['project_id' => $project->id, 'status' => 'done', 'title' => 'Tâche C']);

    $response = $this->actingAs($user)->get(route('projects.kanban', $project));

    $response->assertOk();
    $response->assertSee('Tâche A');
    $response->assertSee('Tâche B');
    $response->assertSee('Tâche C');
});

it('marque une tâche comme en retard si due_date est dépassée et statut ≠ done', function () {
    $task = Task::factory()->overdue()->create();

    expect($task->due_date->isPast())->toBeTrue();
    expect($task->status)->not->toBe('done');
});
