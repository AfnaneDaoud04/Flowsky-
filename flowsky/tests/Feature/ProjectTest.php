<?php

use App\Models\Project;
use App\Models\User;

// ⚠️ Adapte les noms de route (route('projects.show', $project) etc.)
// s'ils diffèrent de tes vrais noms — vérifie avec `php artisan route:list`.

it('permet à un utilisateur connecté de créer un projet et devient manager', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('projects.store'), [
        'name' => 'Site vitrine client X',
        'description' => 'Refonte du site',
    ]);

    $response->assertRedirect();

    $this->assertDatabaseHas('projects', ['name' => 'Site vitrine client X']);

    $project = Project::where('name', 'Site vitrine client X')->first();

    $this->assertDatabaseHas('project_user', [
        'project_id' => $project->id,
        'user_id' => $user->id,
        'role' => 'manager',
    ]);
});

it('permet au manager de modifier son propre projet', function () {
    $manager = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($manager, ['role' => 'manager']);

    $response = $this->actingAs($manager)->patch(route('projects.update', $project), [
        'name' => 'Nouveau nom',
        'description' => $project->description,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('projects', ['id' => $project->id, 'name' => 'Nouveau nom']);
});

it('refuse à un contributeur de modifier le projet', function () {
    $contributor = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($contributor, ['role' => 'contributor']);

    $response = $this->actingAs($contributor)->patch(route('projects.update', $project), [
        'name' => 'Hack',
    ]);

    $response->assertForbidden(); // 403
});

it('refuse à un client de modifier ou supprimer le projet', function () {
    $client = User::factory()->create();
    $project = Project::factory()->create();
    $project->users()->attach($client, ['role' => 'client']);

    $this->actingAs($client)
        ->patch(route('projects.update', $project), ['name' => 'Hack'])
        ->assertForbidden();

    $this->actingAs($client)
        ->delete(route('projects.destroy', $project))
        ->assertForbidden();

    $this->assertDatabaseHas('projects', ['id' => $project->id]);
});

it('refuse à un utilisateur totalement étranger au projet de le consulter', function () {
    $outsider = User::factory()->create();
    $project = Project::factory()->create();
    // aucun attach() — l'utilisateur n'est pas membre du tout

    $this->actingAs($outsider)
        ->get(route('projects.show', $project))
        ->assertForbidden();
});

it('empêche un utilisateur non connecté d\'accéder aux projets', function () {
    $project = Project::factory()->create();

    $this->get(route('projects.show', $project))->assertRedirect(route('login'));
});
