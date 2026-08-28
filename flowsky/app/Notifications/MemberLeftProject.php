<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MemberLeftProject extends Notification
{
    use Queueable;

    public function __construct(public Project $project, public User $member)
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
            'action_url'   => route('projects.show', $this->project),
            'message'      => "{$this->member->name} a quitté le projet « {$this->project->name} »",
        ];
    }
}