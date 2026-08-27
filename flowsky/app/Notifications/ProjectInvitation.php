<?php

namespace App\Notifications;

use App\Models\Invitation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectInvitation extends Notification
{
    use Queueable;

    public function __construct(public Invitation $invitation)
    {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'invitation_id' => $this->invitation->id,
            'project_id'    => $this->invitation->project_id,
            'project_name'  => $this->invitation->project->name,
            'role'          => $this->invitation->role,
            'action_url'    => route('invitations.accept', $this->invitation->token),
            'message'       => "Vous avez été invité(e) à rejoindre le projet « {$this->invitation->project->name} » en tant que {$this->invitation->role}",
        ];
    }
}