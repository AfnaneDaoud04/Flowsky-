<?php

use App\Models\Note;
use App\Models\User;

it('permet à un membre du projet d\'ajouter une réaction sur une note', function () {
    $user = User::factory()->create();
    $note = Note::factory()->create();
    $note->task->project->users()->attach($user, ['role' => 'contributor']);

    $response = $this->actingAs($user)->post(route('notes.reactions.toggle', $note), [
        'emoji' => '👍',
    ]);

    $response->assertOk();
    $this->assertDatabaseHas('note_reactions', [
        'note_id' => $note->id,
        'user_id' => $user->id,
        'emoji' => '👍',
    ]);
});

it('retire la réaction si l\'utilisateur reclique sur le même emoji (toggle)', function () {
    $user = User::factory()->create();
    $note = Note::factory()->create();
    $note->task->project->users()->attach($user, ['role' => 'contributor']);

    // premier clic : ajoute
    $this->actingAs($user)->post(route('notes.reactions.toggle', $note), ['emoji' => '🔥']);
    $this->assertDatabaseHas('note_reactions', [
        'note_id' => $note->id, 'user_id' => $user->id, 'emoji' => '🔥',
    ]);

    // deuxième clic : retire
    $this->actingAs($user)->post(route('notes.reactions.toggle', $note), ['emoji' => '🔥']);
    $this->assertDatabaseMissing('note_reactions', [
        'note_id' => $note->id, 'user_id' => $user->id, 'emoji' => '🔥',
    ]);
});

it('permet à deux utilisateurs différents de réagir avec le même emoji sans conflit', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();
    $note = Note::factory()->create();
    $note->task->project->users()->attach($userA, ['role' => 'contributor']);
    $note->task->project->users()->attach($userB, ['role' => 'contributor']);

    $this->actingAs($userA)->post(route('notes.reactions.toggle', $note), ['emoji' => '✅']);
    $this->actingAs($userB)->post(route('notes.reactions.toggle', $note), ['emoji' => '✅']);

    expect($note->reactions()->where('emoji', '✅')->count())->toBe(2);
});
