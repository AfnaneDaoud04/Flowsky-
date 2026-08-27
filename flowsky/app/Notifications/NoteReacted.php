<?php

namespace App\Notifications;

use App\Models\Note;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NoteReacted extends Notification
{
    use Queueable;

    public function __construct(
        public Note $note,
        public string $emoji,
        public string $reactorName
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

        public function toArray(object $notifiable): array
    {
        return [
            'message' => "{$this->reactorName} a réagi {$this->emoji} à votre note.",
            'note_id' => $this->note->id,
            'task_id' => $this->note->task_id,
            'action_url' => route('tasks.show', $this->note->task),
        ];
    }
}