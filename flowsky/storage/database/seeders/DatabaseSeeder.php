<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Note;
use App\Models\NoteReaction;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database avec un jeu de données de démo réaliste.
     * Exécuter avec : php artisan db:seed
     * (ou php artisan migrate:fresh --seed pour repartir de zéro)
     */
    public function run(): void
    {
        // ────────────────────────────────────────────────
        // 1. Comptes utilisateurs — un par rôle, faciles à présenter en démo
        // ────────────────────────────────────────────────

        $alice = User::factory()->create([
            'name' => 'Afnan Daoud',
            'email' => 'afnandaoud@flowsky.test', // manager
        ]);

        $bob = User::factory()->create([
            'name' => 'Ahmed',
            'email' => 'ahmed@flowsky.test', // contributeur
        ]);

        $chloe = User::factory()->create([
            'name' => 'Sarah',
            'email' => 'sarah@flowsky.test', // contributrice
        ]);

        $david = User::factory()->create([
            'name' => 'Dina',
            'email' => 'dina@flowsky.test', // client (lecture seule)
        ]);

        // Quelques utilisateurs supplémentaires, pour peupler un peu plus
        $extras = User::factory(4)->create();

        // ────────────────────────────────────────────────
        // 2. Projet 1 — "Refonte site vitrine" (le projet principal de démo)
        // ────────────────────────────────────────────────

        $projectA = Project::factory()->create([
            'name' => 'Refonte site vitrine',
            'description' => 'Modernisation complète du site institutionnel : nouveau design, nouvelle arborescence, optimisation SEO.',
            'created_by' => $alice->id,
        ]);

        $projectA->users()->attach($alice->id, ['role' => 'manager']);
        $projectA->users()->attach($bob->id, ['role' => 'contributor']);
        $projectA->users()->attach($chloe->id, ['role' => 'contributor']);
        $projectA->users()->attach($david->id, ['role' => 'client']);

        $this->logActivity($projectA, $alice, "a créé le projet « {$projectA->name} »");
        $this->logActivity($projectA, $alice, "a ajouté {$bob->name} au projet en tant que contributor");
        $this->logActivity($projectA, $alice, "a ajouté {$chloe->name} au projet en tant que contributor");
        $this->logActivity($projectA, $alice, "a ajouté {$david->name} au projet en tant que client");

        // Tâches variées : priorités, statuts, échéances passées/futures
        $tasksA = collect([
            ['title' => 'Maquette page d\'accueil', 'priority' => 'high', 'status' => 'done', 'due_date' => now()->subDays(10), 'assignees' => [$bob]],
            ['title' => 'Intégration HTML/CSS de la page d\'accueil', 'priority' => 'high', 'status' => 'in_progress', 'due_date' => now()->addDays(3), 'assignees' => [$bob, $chloe]],
            ['title' => 'Rédaction des contenus SEO', 'priority' => 'medium', 'status' => 'todo', 'due_date' => now()->addDays(7), 'assignees' => [$chloe]],
            ['title' => 'Correction bug affichage mobile', 'priority' => 'critical', 'status' => 'todo', 'due_date' => now()->subDays(2), 'assignees' => [$bob]], // en retard, volontairement
            ['title' => 'Mise en place du formulaire de contact', 'priority' => 'medium', 'status' => 'in_progress', 'due_date' => now()->addDays(5), 'assignees' => [$chloe]],
            ['title' => 'Tests de compatibilité navigateurs', 'priority' => 'low', 'status' => 'todo', 'due_date' => now()->addDays(12), 'assignees' => []],
        ]);

        $createdTasksA = $tasksA->map(function ($data) use ($projectA, $alice) {
            $task = Task::factory()->create([
                'project_id' => $projectA->id,
                'title' => $data['title'],
                'priority' => $data['priority'],
                'status' => $data['status'],
                'due_date' => $data['due_date'],
                'created_by' => $alice->id,
            ]);

            $task->assignees()->attach(collect($data['assignees'])->pluck('id'));

            $this->logActivity($projectA, $alice, "a créé la tâche « {$task->title} »");

            return $task;
        });

        // Quelques notes + réactions sur la première tâche, pour montrer le fil de discussion
        $firstTask = $createdTasksA->first();

        $note1 = Note::create([
            'task_id' => $firstTask->id,
            'user_id' => $bob->id,
            'content' => 'Maquette terminée, dispo dans le dossier Figma partagé.',
        ]);
        NoteReaction::create(['note_id' => $note1->id, 'user_id' => $alice->id, 'emoji' => '👍']);
        NoteReaction::create(['note_id' => $note1->id, 'user_id' => $chloe->id, 'emoji' => '🔥']);

        $note2 = Note::create([
            'task_id' => $firstTask->id,
            'user_id' => $alice->id,
            'content' => 'Parfait, on valide. On peut passer à l\'intégration.',
        ]);
        NoteReaction::create(['note_id' => $note2->id, 'user_id' => $bob->id, 'emoji' => '✅']);

        $this->logActivity($projectA, $bob, "a commenté la tâche « {$firstTask->title} »");
        $this->logActivity($projectA, $alice, "a commenté la tâche « {$firstTask->title} »");

        // ────────────────────────────────────────────────
        // 3. Projet 2 — "Application mobile interne" (deuxième projet, pour montrer le multi-projets)
        // ────────────────────────────────────────────────

        $projectB = Project::factory()->create([
            'name' => 'Application mobile interne',
            'description' => 'App interne pour la gestion des notes de frais des équipes terrain.',
            'created_by' => $alice->id,
        ]);

        $projectB->users()->attach($alice->id, ['role' => 'manager']);
        $projectB->users()->attach($bob->id, ['role' => 'contributor']);

        $this->logActivity($projectB, $alice, "a créé le projet « {$projectB->name} »");

        $tasksB = collect([
            ['title' => 'Étude technique Flutter vs React Native', 'priority' => 'medium', 'status' => 'done', 'due_date' => now()->subDays(20)],
            ['title' => 'Écran de connexion', 'priority' => 'high', 'status' => 'in_progress', 'due_date' => now()->addDays(4)],
            ['title' => 'Écran de saisie de note de frais', 'priority' => 'high', 'status' => 'todo', 'due_date' => now()->addDays(9)],
        ]);

        $tasksB->each(function ($data) use ($projectB, $alice, $bob) {
            $task = Task::factory()->create([
                'project_id' => $projectB->id,
                'title' => $data['title'],
                'priority' => $data['priority'],
                'status' => $data['status'],
                'due_date' => $data['due_date'],
                'created_by' => $alice->id,
            ]);
            $task->assignees()->attach($bob->id);

            $this->logActivity($projectB, $alice, "a créé la tâche « {$task->title} »");
        });

        // ────────────────────────────────────────────────
        // 4. Un compte "vide" pratique pour tester le cas limite en direct pendant la démo
        // ────────────────────────────────────────────────

        User::factory()->create([
            'name' => 'Compte Vide (démo)',
            'email' => 'vide@flowsky.test',
        ]);

        $this->command->info('Seed terminé. Comptes de démo (mot de passe : password) :');
        $this->command->line('  Manager      → afnandaoud@flowsky.test');
        $this->command->line('  Contributeur → ahmed@flowsky.test');
        $this->command->line('  Contributeur → sarah@flowsky.test');
        $this->command->line('  Client       → dina@flowsky.test');
        $this->command->line('  Vide (démo)  → vide@flowsky.test');
    }

    /**
     * Petit raccourci pour créer une entrée d'activité manuellement.
     * (Utile ici car les Events ne se déclenchent que via les contrôleurs HTTP,
     * pas quand on crée les modèles directement dans un seeder.)
     */
    private function logActivity(Project $project, User $user, string $description): void
    {
        Activity::create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'description' => $description,
        ]);
    }
}