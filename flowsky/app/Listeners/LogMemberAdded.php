<?php

namespace App\Listeners;

use App\Events\MemberAdded;
use App\Models\Activity;

class LogMemberAdded
{
    private array $roleLabels = [
        'manager'     => 'manager',
        'contributor' => 'contributeur',
        'client'      => 'client',
    ];

    public function handle(MemberAdded $event): void
    {
        Activity::create([
            'project_id' => $event->project->id,
            'user_id' => $event->member->id,
            'description' => "a rejoint le projet en tant que {$this->label($event->role)}",
        ]);
    }

    private function label(string $role): string
    {
        return $this->roleLabels[$role] ?? $role;
    }
}