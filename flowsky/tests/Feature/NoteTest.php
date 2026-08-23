<?php

use App\Models\Note;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

it('permet à un contributeur d\'ajouter une note sur une tâche', function () {
    $contributor = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($contributor, ['role' => 'contributor']);
    $task = Task::factory()->create(['project_id' => $project->id]);

    $response = $this->actingAs($contributor)->post(route('notes.store', $task), [
        'content' => 'On a un souci de perf ici.',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('notes', [
        'task_id' => $task->id,
        'user_id' => $contributor->id,
        'content' => 'On a un souci de perf ici.',
    ]);
});

it('refuse à un client d\'ajouter une note (lecture seule)', function () {
    $client = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($client, ['role' => 'client']);
    $task = Task::factory()->create(['project_id' => $project->id]);

    $this->actingAs($client)
        ->post(route('notes.store', $task), ['content' => 'Interdit'])
        ->assertForbidden();
});

it('permet à l\'auteur de supprimer sa propre note', function () {
    $author = User::factory()->create();
    $task = Task::factory()->create();
    $task->project->users()->attach($author, ['role' => 'contributor']);
    $note = Note::factory()->create(['task_id' => $task->id, 'user_id' => $author->id]);

    $this->actingAs($author)
        ->delete(route('notes.destroy', $note))
        ->assertRedirect();

    $this->assertDatabaseMissing('notes', ['id' => $note->id]);
});

it('permet au manager de supprimer la note de quelqu\'un d\'autre', function () {
    $manager = User::factory()->create();
    $author = User::factory()->create();
    $task = Task::factory()->create();
    $task->project->users()->attach($manager, ['role' => 'manager']);
    $task->project->users()->attach($author, ['role' => 'contributor']);
    $note = Note::factory()->create(['task_id' => $task->id, 'user_id' => $author->id]);

    $this->actingAs($manager)
        ->delete(route('notes.destroy', $note))
        ->assertRedirect();

    $this->assertDatabaseMissing('notes', ['id' => $note->id]);
});

it('refuse à un contributeur de supprimer la note d\'un autre contributeur', function () {
    $authorA = User::factory()->create();
    $contribB = User::factory()->create();
    $task = Task::factory()->create();
    $task->project->users()->attach($authorA, ['role' => 'contributor']);
    $task->project->users()->attach($contribB, ['role' => 'contributor']);
    $note = Note::factory()->create(['task_id' => $task->id, 'user_id' => $authorA->id]);

    $this->actingAs($contribB)
        ->delete(route('notes.destroy', $note))
        ->assertForbidden();

    $this->assertDatabaseHas('notes', ['id' => $note->id]);
});
