<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RemovedFromProject extends Notification
{
    use Queueable;

    public function __construct(public Project $project)
    {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'project_id'   => $this->project->id,
            'project_name' => $this->project->name,
            'action_url'   => route('projects.index'),
            'message'      => "Vous avez été retiré(e) du projet « {$this->project->name} »",
        ];
    }
}