<?php

namespace App\Observers;

use App\Models\Task;
use App\Notifications\TaskUpdated;

class TaskObserver
{
    /**
     * Champs surveillés : un changement sur l'un d'eux déclenche une notification
     * pour les assignés actuels de la tâche.
     */
    private array $watched = ['status', 'priority', 'due_date'];

    private array $labels = [
        'status'   => 'statut',
        'priority' => 'priorité',
        'due_date' => 'échéance',
    ];

    public function updated(Task $task): void
    {
        $dirty = array_intersect(array_keys($task->getChanges()), $this->watched);

        if (empty($dirty)) {
            return;
        }

        $changes = array_map(fn ($field) => $this->labels[$field] ?? $field, $dirty);

        foreach ($task->assignees as $assignee) {
            // On ne notifie pas l'auteur du changement lui-même
            if ($assignee->id !== auth()->id()) {
                $assignee->notify(new TaskUpdated($task, $changes));
            }
        }
    }
}