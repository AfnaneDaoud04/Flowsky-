<?php

namespace App\Observers;

use App\Models\Task;
use App\Notifications\TaskUpdated;

class TaskObserver
{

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

            if ($assignee->id !== auth()->id()) {
                $assignee->notify(new TaskUpdated($task, $changes));
            }
        }
    }
}