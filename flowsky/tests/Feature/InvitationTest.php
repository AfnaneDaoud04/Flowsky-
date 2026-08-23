<?php

use App\Models\Invitation;
use App\Models\Project;
use App\Models\User;

it('permet au manager de créer une invitation pour un projet', function () {
    $manager = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($manager, ['role' => 'manager']);

    $response = $this->actingAs($manager)->post(route('invitations.store', $project), [
        'email' => 'nouveau@example.com',
        'role' => 'contributor',
    ]);

    $response->assertRedirect();

    $this->assertDatabaseHas('invitations', [
        'project_id' => $project->id,
        'email' => 'nouveau@example.com',
        'role' => 'contributor',
    ]);
});

it('refuse à un contributeur d\'inviter quelqu\'un', function () {
    $contributor = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($contributor, ['role' => 'contributor']);

    $this->actingAs($contributor)
        ->post(route('invitations.store', $project), [
            'email' => 'x@example.com',
            'role' => 'contributor',
        ])
        ->assertForbidden();
});

it('ajoute l\'utilisateur au projet avec le bon rôle quand il accepte l\'invitation', function () {
    $invited = User::factory()->create();
    $invitation = Invitation::factory()->create([
        'email' => $invited->email,
        'role' => 'client',
    ]);

    $response = $this->actingAs($invited)
        ->get(route('invitations.accept', $invitation->token));

    $response->assertRedirect();

    $this->assertDatabaseHas('project_user', [
        'project_id' => $invitation->project_id,
        'user_id' => $invited->id,
        'role' => 'client',
    ]);

    $this->assertNotNull($invitation->fresh()->used_at);
});

it('refuse une invitation expirée', function () {
    $invited = User::factory()->create();
    $invitation = Invitation::factory()->expired()->create(['email' => $invited->email]);

    $response = $this->actingAs($invited)
        ->get(route('invitations.accept', $invitation->token));

    $response->assertForbidden(); // ou assertStatus(410) selon ton implémentation

    $this->assertDatabaseMissing('project_user', [
        'project_id' => $invitation->project_id,
        'user_id' => $invited->id,
    ]);
});

it('refuse une invitation déjà utilisée', function () {
    $invited = User::factory()->create();
    $invitation = Invitation::factory()->used()->create(['email' => $invited->email]);

    $this->actingAs($invited)
        ->get(route('invitations.accept', $invitation->token))
        ->assertForbidden();
});

it('redirige un visiteur non connecté vers l\'inscription avant d\'accepter', function () {
    $invitation = Invitation::factory()->create();

    $this->get(route('invitations.accept', $invitation->token))
        ->assertRedirect(route('register'));
});
