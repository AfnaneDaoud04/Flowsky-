<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

it('permet à un contributeur de créer une tâche et de se l\'assigner', function () {
    $contributor = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($contributor, ['role' => 'contributor']);

    $response = $this->actingAs($contributor)->post(route('projects.tasks.store', $project), [
        'title' => 'Corriger le bug de login',
        'description' => 'Le formulaire ne valide pas',
        'priority' => 'high',
        'status' => 'todo',
        'due_date' => now()->addDays(5)->toDateString(),
        'assignees' => [$contributor->id],
    ]);

    $response->assertRedirect();

    $this->assertDatabaseHas('tasks', [
        'project_id' => $project->id,
        'title' => 'Corriger le bug de login',
    ]);

    $task = Task::where('title', 'Corriger le bug de login')->first();

    $this->assertDatabaseHas('task_user', [
        'task_id' => $task->id,
        'user_id' => $contributor->id,
    ]);
});

it('refuse à un client de créer une tâche', function () {
    $client = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($client, ['role' => 'client']);

    $this->actingAs($client)
        ->post(route('projects.tasks.store', $project), [
            'title' => 'Tâche interdite',
            'priority' => 'low',
            'status' => 'todo',
        ])
        ->assertForbidden();
});

it('refuse à un client de modifier une tâche existante', function () {
    $client = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($client, ['role' => 'client']);
    $task = Task::factory()->create(['project_id' => $project->id]);

    $this->actingAs($client)
        ->patch(route('tasks.update', $task), ['title' => 'Modifié'])
        ->assertForbidden();
});

it('permet d\'assigner une tâche à plusieurs contributeurs', function () {
    $manager = User::factory()->create();
    $contribA = User::factory()->create();
    $contribB = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($manager, ['role' => 'manager']);
    $project->users()->attach($contribA, ['role' => 'contributor']);
    $project->users()->attach($contribB, ['role' => 'contributor']);

    $task = Task::factory()->create(['project_id' => $project->id]);
    $task->assignees()->sync([$contribA->id, $contribB->id]);

    expect($task->assignees)->toHaveCount(2);
});

it('filtre correctement les tâches par priorité et par statut', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($user, ['role' => 'manager']);

    Task::factory()->create(['project_id' => $project->id, 'priority' => 'critical', 'status' => 'todo', 'title' => 'Tâche prioritaire']);
    Task::factory()->create(['project_id' => $project->id, 'priority' => 'low', 'status' => 'done', 'title' => 'Tâche secondaire']);

    $response = $this->actingAs($user)->get(route('projects.tasks.index', $project) . '?priority=critical');

    $response->assertOk();
    $response->assertSee('Tâche prioritaire');
    $response->assertDontSee('Tâche secondaire');
});

it('affiche dans "Mes tâches" uniquement les tâches assignées à l\'utilisateur, tous projets confondus', function () {
    $user = User::factory()->create();

    $projectA = Project::factory()->create();
    $projectB = Project::factory()->create();
    $projectA->users()->attach($user, ['role' => 'contributor']);
    $projectB->users()->attach($user, ['role' => 'contributor']);

    $myTask = Task::factory()->create(['project_id' => $projectA->id, 'title' => 'Ma tâche à moi']);
    $myTask->assignees()->attach($user);

    $notMyTask = Task::factory()->create(['project_id' => $projectB->id, 'title' => 'Tâche de quelqu\'un d\'autre']);

    $response = $this->actingAs($user)->get(route('my-tasks.index'));

    $response->assertSee('Ma tâche à moi');
    $response->assertDontSee('Tâche de quelqu\'un d\'autre');
});
