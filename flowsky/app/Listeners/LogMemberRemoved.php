<?php

namespace App\Listeners;

use App\Events\MemberRemoved;
use App\Models\Activity;

class LogMemberRemoved
{
    public function handle(MemberRemoved $event): void
    {
        if ($event->removedBy) {
            Activity::create([
                'project_id' => $event->project->id,
                'user_id' => $event->removedBy->id,
                'description' => "a retiré {$event->member->name} du projet",
            ]);
        } else {
            Activity::create([
                'project_id' => $event->project->id,
                'user_id' => $event->member->id,
                'description' => 'a quitté le projet',
            ]);
        }
    }
}